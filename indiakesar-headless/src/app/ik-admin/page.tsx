"use client";

import { api, tokenStore } from "@/lib/api";
import React, { useState, useEffect } from "react";
import AnimatePage from "@/components/AnimatePage";
import { Button } from "@/components/ui/button";
import { Card, CardContent } from "@/components/ui/card";
import {
  Lock, Mail, Loader2, TrendingUp, Package, CheckCircle,
  Clock, LogOut, AlertTriangle, RefreshCw, Plus, Edit2,
  Trash2, Image as ImageIcon, Tag
} from "lucide-react";

interface Order {
  id: number;
  razorpay_order_id: string;
  razorpay_payment_id: string | null;
  customer_name: string;
  customer_email: string;
  customer_phone: string | null;
  shipping_address: string;
  product_details: string;
  amount_paid: number;
  status: string;
  created_at: string;
}

interface Product {
  id: string;
  name: string;
  slug: string;
  weight: string;
  original_price: string;
  price: string;
  benefits: string[];
  images: string[];
}

interface GalleryItem {
  id: string;
  title: string;
  category: string;
  image: string;
  description: string;
}

const EMPTY_PRODUCT_FORM = {
  name: "", weight: "1 Gram",
  original_price: "", price: "",
  benefitsText: "Helps during pregnancy\nGood for skin care",
};

const EMPTY_GALLERY_FORM = {
  title: "", category: "Fields",
  image: "/gallery/fields.jpg", description: ""
};

export default function AdminPage() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [checkingAuth, setCheckingAuth] = useState(true);
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [loginError, setLoginError] = useState("");
  const [loggingIn, setLoggingIn] = useState(false);

  const [activeTab, setActiveTab] = useState<"orders" | "products" | "gallery">("orders");

  const [orders, setOrders] = useState<Order[]>([]);
  const [loadingOrders, setLoadingOrders] = useState(false);
  const [updatingId, setUpdatingId] = useState<number | null>(null);

  const [products, setProducts] = useState<Product[]>([]);
  const [loadingProducts, setLoadingProducts] = useState(false);
  const [isProductModalOpen, setIsProductModalOpen] = useState(false);
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);
  const [productForm, setProductForm] = useState(EMPTY_PRODUCT_FORM);

  const [galleryItems, setGalleryItems] = useState<GalleryItem[]>([]);
  const [loadingGallery, setLoadingGallery] = useState(false);
  const [isGalleryModalOpen, setIsGalleryModalOpen] = useState(false);
  const [editingGallery, setEditingGallery] = useState<GalleryItem | null>(null);
  const [galleryForm, setGalleryForm] = useState(EMPTY_GALLERY_FORM);

  const [galleryImageFile, setGalleryImageFile] = useState<File | null>(null);
  const [galleryImagePreview, setGalleryImagePreview] = useState<string>('');

  const [productImageFiles, setProductImageFiles] = useState<File[]>([]);
  const [productImagePreviews, setProductImagePreviews] = useState<string[]>([]);

  useEffect(() => { fetchInitialData(); }, []);

  // ── Auth ────────────────────────────────────────────────────────────────────

  const fetchInitialData = async () => {
    setLoadingOrders(true);
    try {
      const res = await api.get("/api/admin/orders");
      const data = await res.json();
      if (res.ok && data.success) {
        setOrders(data.orders);
        setIsLoggedIn(true);
        loadProductsList();
        loadGalleryList();
      } else {
        setIsLoggedIn(false);
      }
    } catch {
      setIsLoggedIn(false);
    } finally {
      setCheckingAuth(false);
      setLoadingOrders(false);
    }
  };

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault();
    setLoginError("");
    setLoggingIn(true);
    try {
      const res = await api.post("/api/auth/sign-in", { email, password });
      const data = await res.json();
      if (res.ok && data.success) {
        tokenStore.set(data.token);  // save token
        setIsLoggedIn(true);
        fetchInitialData();          // now load orders with token in place
      } else {
        setLoginError(data.message || "Authentication failed. Try again.");
      }
    } catch {
      setLoginError("Failed to connect to backend API.");
    } finally {
      setLoggingIn(false);
    }
  };

  const handleLogout = async () => {
    try { await api.post("/api/auth/sign-out", {}); } catch { }
    tokenStore.clear();
    setIsLoggedIn(false);
    setOrders([]);
    setProducts([]);
    setGalleryItems([]);
  };

  // ── Orders ──────────────────────────────────────────────────────────────────

  const handleStatusChange = async (orderId: number, currentStatus: string, nextStatus: string) => {
    if (currentStatus === nextStatus) return;
    setUpdatingId(orderId);
    try {
      const res = await api.put("/api/admin/orders", { orderId, status: nextStatus });
      const data = await res.json();
      if (res.ok && data.success) {
        setOrders(prev => prev.map(o => o.id === orderId ? { ...o, status: nextStatus } : o));
      } else {
        alert(data.message || "Failed to update order status.");
      }
    } catch {
      alert("Failed to update status on server.");
    } finally {
      setUpdatingId(null);
    }
  };

  // ── Products ────────────────────────────────────────────────────────────────

  const loadProductsList = async () => {
    setLoadingProducts(true);
    try {
      const res = await api.get("/api/products");
      const data = await res.json();
      if (res.ok && data.success) setProducts(data.products);
    } catch (err) {
      console.error("Failed to load products:", err);
    } finally {
      setLoadingProducts(false);
    }
  };

  const openProductAdd = () => {
    setEditingProduct(null);
    setProductForm(EMPTY_PRODUCT_FORM);
    setProductImageFiles([]);
    setProductImagePreviews([]);
    setIsProductModalOpen(true);
  };

  const openProductEdit = (product: Product) => {
    setEditingProduct(product);
    setProductForm({
      name: product.name,
      weight: product.weight,
      original_price: String(product.original_price),
      price: String(product.price),
      benefitsText: (Array.isArray(product.benefits) ? product.benefits : []).join("\n"),
    });
    setProductImageFiles([]);
    setProductImagePreviews(Array.isArray(product.images) ? product.images : []);
    setIsProductModalOpen(true);
  };

  const handleProductSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    const formData = new FormData();
    formData.append('name', productForm.name);
    formData.append('weight', productForm.weight);
    formData.append('original_price', productForm.original_price);
    formData.append('price', productForm.price);
    formData.append('benefits', productForm.benefitsText);
    productImageFiles.forEach(file => formData.append('images[]', file));

    const url = editingProduct
      ? `/api/admin/products/${editingProduct.id}/update`
      : '/api/admin/products';

    try {
      const res = await api.postForm(url, formData);
      const data = await res.json();
      if (res.ok && data.success) { setIsProductModalOpen(false); loadProductsList(); }
      else alert(data.message || 'Operation failed.');
    } catch {
      alert('Failed to communicate with products API.');
    }
  };

  const handleProductDelete = async (id: string) => {
    if (!confirm("Are you sure you want to delete this product?")) return;
    try {
      const res = await api.delete(`/api/admin/products/${id}`);
      const data = await res.json();
      if (res.ok && data.success) loadProductsList();
      else alert(data.message || "Failed to delete product.");
    } catch {
      alert("Failed to delete product on backend.");
    }
  };

  // ── Gallery ─────────────────────────────────────────────────────────────────

  const loadGalleryList = async () => {
    setLoadingGallery(true);
    try {
      const res = await api.get("/api/gallery");
      const data = await res.json();
      if (res.ok && data.success) setGalleryItems(data.gallery);
    } catch (err) {
      console.error("Failed to load gallery:", err);
    } finally {
      setLoadingGallery(false);
    }
  };

  const openGalleryAdd = () => {
    setEditingGallery(null);
    setGalleryForm(EMPTY_GALLERY_FORM);
    setGalleryImageFile(null);
    setGalleryImagePreview('');
    setIsGalleryModalOpen(true);
  };

  const openGalleryEdit = (item: GalleryItem) => {
    setEditingGallery(item);
    setGalleryForm({ title: item.title, category: item.category, image: item.image, description: item.description });
    setGalleryImageFile(null);
    setGalleryImagePreview(item.image);
    setIsGalleryModalOpen(true);
  };

  const handleGallerySubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    try {
      const formData = new FormData();
      formData.append('title', galleryForm.title);
      formData.append('category', galleryForm.category);
      formData.append('description', galleryForm.description);
      if (galleryImageFile) formData.append('image', galleryImageFile);

      const url = editingGallery
        ? `/api/admin/gallery/${editingGallery.id}/update`
        : '/api/admin/gallery';

      const res = await api.postForm(url, formData);
      const data = await res.json();
      if (res.ok && data.success) { setIsGalleryModalOpen(false); loadGalleryList(); }
      else alert(data.message || 'Operation failed.');
    } catch {
      alert('Failed to save gallery item.');
    }
  };

  const handleGalleryDelete = async (id: string) => {
    if (!confirm("Are you sure you want to delete this photo?")) return;
    try {
      const res = await api.delete(`/api/admin/gallery/${id}`);
      const data = await res.json();
      if (res.ok && data.success) loadGalleryList();
      else alert(data.message || "Failed to delete gallery item.");
    } catch {
      alert("Failed to delete gallery item on backend.");
    }
  };

  // ── Stats ───────────────────────────────────────────────────────────────────

  const totalSales = orders.reduce((sum, o) => sum + Number(o.amount_paid), 0);
  const pendingOrders = orders.filter(o => o.status === "paid").length;
  const shippedOrders = orders.filter(o => o.status === "shipped").length;
  const deliveredOrders = orders.filter(o => o.status === "delivered").length;

  // ── Render ──────────────────────────────────────────────────────────────────

  if (checkingAuth) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center bg-[#fafaf9]">
        <Loader2 className="h-8 w-8 text-[#d97706] animate-spin" />
        <span className="text-stone-500 text-xs font-bold uppercase tracking-widest mt-4">Verifying admin session...</span>
      </div>
    );
  }

  return (
    <AnimatePage>
      <div className="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[300px] bg-gradient-to-b from-[#d97706]/5 via-transparent to-transparent blur-[120px] pointer-events-none z-0" />

      <section className="relative py-14 bg-linear-to-r from-[#4c1d95] via-[#b45309] to-[#4c1d95] overflow-hidden border-b border-stone-200/50 mb-12">
        <div className="absolute inset-0 bg-radial-gradient from-[#d97706]/40 via-transparent to-transparent opacity-80 animate-pulse pointer-events-none" />
        <div className="absolute inset-x-0 bottom-0 h-10 bg-linear-to-t from-black/10 to-transparent pointer-events-none" />
        <div className="container mx-auto px-4 text-center space-y-2 relative z-10">
          <span className="text-[#fef3c7] text-[9px] md:text-[10px] font-bold uppercase tracking-[0.3em] block animate-pulse">
            India Kesar Management
          </span>
          <h1 className="font-serif text-2xl sm:text-4xl md:text-5xl font-black text-white uppercase tracking-[0.18em] leading-none select-none">
            ADMIN DASHBOARD
          </h1>
          <div className="h-[2px] w-12 bg-gradient-to-r from-transparent via-[#fef3c7] to-transparent mx-auto mt-2" />
        </div>
      </section>

      <div className="container mx-auto px-4 md:px-8 max-w-7xl">
        {!isLoggedIn ? (
          /* LOGIN */
          <div className="max-w-md mx-auto my-12">
            <Card className="bg-white border border-stone-200 rounded-none shadow-md overflow-hidden relative">
              <div className="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#4c1d95] to-[#d97706]" />
              <CardContent className="p-8 space-y-6">
                <div className="text-center space-y-2">
                  <span className="text-[9px] text-[#d97706] font-bold tracking-widest uppercase block">Secure Portal Access</span>
                  <h2 className="font-serif text-xl font-bold text-stone-900 uppercase tracking-wider">Manager Authentication</h2>
                </div>

                {loginError && (
                  <div className="bg-rose-50 border border-rose-100 text-rose-600 text-xs p-3.5 flex items-center gap-2 font-medium">
                    <AlertTriangle className="h-4 w-4 shrink-0" />
                    <span>{loginError}</span>
                  </div>
                )}

                <form onSubmit={handleLogin} className="space-y-4 text-xs font-sans">
                  <div>
                    <label className="text-[9px] text-stone-500 uppercase tracking-widest block font-bold mb-1.5">Admin Email</label>
                    <div className="relative">
                      <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400"><Mail className="h-4 w-4" /></span>
                      <input type="email" required value={email} onChange={e => setEmail(e.target.value)}
                        className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none text-stone-800 pl-10 pr-4 py-3 rounded-none text-xs"
                        placeholder="admin@indiakesar.com" />
                    </div>
                  </div>
                  <div>
                    <label className="text-[9px] text-stone-500 uppercase tracking-widest block font-bold mb-1.5">Secure Password</label>
                    <div className="relative">
                      <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400"><Lock className="h-4 w-4" /></span>
                      <input type="password" required value={password} onChange={e => setPassword(e.target.value)}
                        className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none text-stone-800 pl-10 pr-4 py-3 rounded-none text-xs"
                        placeholder="••••••••••••" />
                    </div>
                  </div>
                  <Button type="submit" disabled={loggingIn}
                    className="w-full bg-[#5c2e91] hover:bg-[#4a154b] text-white font-bold uppercase tracking-widest py-6 rounded-none cursor-pointer flex items-center justify-center gap-2 mt-2">
                    {loggingIn ? <><Loader2 className="h-4 w-4 animate-spin" />Verifying...</> : "Log In"}
                  </Button>
                </form>
              </CardContent>
            </Card>
          </div>
        ) : (
          /* DASHBOARD */
          <div className="space-y-8 font-sans">
            {/* Tab bar + controls */}
            <div className="flex flex-col md:flex-row items-center justify-between gap-4 border-b border-stone-200 pb-6">
              <div className="flex flex-wrap gap-2.5">
                {([
                  { id: "orders", label: "Orders Registry", icon: <Package className="h-4 w-4" /> },
                  { id: "products", label: "Products Manager", icon: <Tag className="h-4 w-4" /> },
                  { id: "gallery", label: "Gallery Manager", icon: <ImageIcon className="h-4 w-4" /> },
                ] as const).map(tab => (
                  <button key={tab.id} onClick={() => setActiveTab(tab.id)}
                    className={`px-5 py-3 text-xs font-bold uppercase tracking-wider border rounded-none cursor-pointer flex items-center gap-2 transition-all ${activeTab === tab.id
                      ? "bg-[#5c2e91] border-[#5c2e91] text-white shadow-md"
                      : "border-stone-200 bg-white text-stone-500 hover:border-stone-300 hover:text-stone-800"
                      }`}>
                    {tab.icon}{tab.label}
                  </button>
                ))}
              </div>
              <div className="flex items-center gap-3 w-full md:w-auto justify-end">
                <Button onClick={fetchInitialData} disabled={loadingOrders || loadingProducts || loadingGallery}
                  variant="ghost"
                  className="border border-stone-200 hover:bg-stone-50 text-stone-600 text-[10px] font-bold uppercase tracking-wider rounded-none px-4 py-5 flex items-center gap-1.5 cursor-pointer bg-white">
                  <RefreshCw className="h-3.5 w-3.5" />Sync Database
                </Button>
                <Button onClick={handleLogout}
                  className="bg-[#d97706] hover:bg-[#b45309] text-white text-[10px] font-bold uppercase tracking-wider rounded-none px-4 py-5 flex items-center gap-1.5 cursor-pointer shadow-sm">
                  <LogOut className="h-3.5 w-3.5" />Sign Out
                </Button>
              </div>
            </div>

            {/* ORDERS TAB */}
            {activeTab === "orders" && (
              <div className="space-y-8 animate-fadeIn">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                  {[
                    { label: "Total Sales", value: `₹${totalSales}`, icon: <TrendingUp className="h-5 w-5" />, color: "#d97706" },
                    { label: "Fulfillment Needed", value: pendingOrders, icon: <Clock className="h-5 w-5" />, color: "#5c2e91" },
                    { label: "In Transit", value: shippedOrders, icon: <Package className="h-5 w-5" />, color: "#2563eb" },
                    { label: "Completed", value: deliveredOrders, icon: <CheckCircle className="h-5 w-5" />, color: "#059669" },
                  ].map(stat => (
                    <div key={stat.label} className="bg-white border border-stone-200 p-6 flex items-center justify-between shadow-sm">
                      <div className="space-y-1.5">
                        <span className="text-[10px] text-stone-400 font-bold uppercase tracking-wider block">{stat.label}</span>
                        <span className="font-serif text-xl sm:text-2xl font-black text-stone-900 block">{stat.value}</span>
                      </div>
                      <div className="h-10 w-10 rounded-full flex items-center justify-center" style={{ background: `${stat.color}18`, color: stat.color }}>
                        {stat.icon}
                      </div>
                    </div>
                  ))}
                </div>

                <div className="bg-white border border-stone-200 overflow-hidden shadow-sm">
                  {orders.length === 0 ? (
                    <div className="p-16 text-center text-stone-400 space-y-3">
                      <Package className="h-12 w-12 text-stone-300 mx-auto" />
                      <p className="font-medium text-stone-600 text-sm">No payment records found.</p>
                    </div>
                  ) : (
                    <div className="overflow-x-auto">
                      <table className="w-full text-left border-collapse text-xs">
                        <thead>
                          <tr className="bg-stone-50 border-b border-stone-200 text-stone-500 text-[10px] uppercase tracking-wider font-bold">
                            <th className="py-4 px-6">Customer & Date</th>
                            <th className="py-4 px-6">Product Details</th>
                            <th className="py-4 px-6">Shipping Address</th>
                            <th className="py-4 px-6">Ref IDs / Value</th>
                            <th className="py-4 px-6 text-center">Fulfillment</th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100 text-stone-600">
                          {orders.map(order => (
                            <tr key={order.id} className="hover:bg-stone-50/50 transition-colors">
                              <td className="py-5 px-6 space-y-1 max-w-[200px]">
                                <span className="font-bold text-stone-850 block">{order.customer_name}</span>
                                <span className="text-[10px] text-stone-400 block font-mono">{order.customer_email}</span>
                                <span className="text-[10px] text-[#d97706] block font-semibold">{order.customer_phone}</span>
                                <span className="text-[9px] text-stone-400 block pt-1">
                                  {new Date(order.created_at).toLocaleDateString("en-IN", { day: "numeric", month: "short", year: "numeric", hour: "2-digit", minute: "2-digit" })}
                                </span>
                              </td>
                              <td className="py-5 px-6 font-mono text-[11px] text-stone-700">{order.product_details}</td>
                              <td className="py-5 px-6 text-stone-500 text-[11px] font-light max-w-[300px] leading-relaxed">{order.shipping_address}</td>
                              <td className="py-5 px-6 space-y-1.5">
                                <div className="font-mono text-[9px] text-stone-400 space-y-0.5">
                                  <div>Order: {order.razorpay_order_id}</div>
                                  <div>Pay ID: {order.razorpay_payment_id || "Uncaptured"}</div>
                                </div>
                                <span className="font-serif text-sm font-black text-stone-850 block">₹{order.amount_paid}</span>
                              </td>
                              <td className="py-5 px-6 text-center">
                                {updatingId === order.id ? (
                                  <div className="inline-flex items-center gap-1.5 text-stone-400 text-[10px]">
                                    <Loader2 className="h-3.5 w-3.5 animate-spin text-[#d97706]" />Updating...
                                  </div>
                                ) : (
                                  <div className="inline-flex border border-stone-200 bg-stone-50 overflow-hidden shadow-sm">
                                    {(["paid", "shipped", "delivered"] as const).map(st => (
                                      <button key={st} onClick={() => handleStatusChange(order.id, order.status, st)}
                                        className={`px-3 py-2 text-[9px] font-extrabold uppercase tracking-wide transition-all cursor-pointer ${order.status === st
                                          ? st === "paid" ? "bg-[#5c2e91] text-white" : st === "shipped" ? "bg-blue-600 text-white" : "bg-emerald-600 text-white"
                                          : "text-stone-400 bg-white hover:text-stone-700 hover:bg-stone-50"
                                          }`}>
                                        {st}
                                      </button>
                                    ))}
                                  </div>
                                )}
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* PRODUCTS TAB */}
            {activeTab === "products" && (
              <div className="space-y-6 animate-fadeIn">
                <div className="flex justify-between items-center">
                  <h3 className="font-serif text-lg font-bold text-stone-900 uppercase">Product Catalog</h3>
                  <Button onClick={openProductAdd}
                    className="bg-[#5c2e91] hover:bg-[#4a154b] text-white text-[10px] font-bold uppercase tracking-wider rounded-none px-4 py-5 flex items-center gap-1.5">
                    <Plus className="h-4 w-4" />Add Product
                  </Button>
                </div>
                <div className="bg-white border border-stone-200 overflow-hidden shadow-sm">
                  {loadingProducts ? (
                    <div className="p-16 text-center text-stone-400">
                      <Loader2 className="h-8 w-8 text-[#d97706] animate-spin mx-auto" />
                      <p className="mt-2 text-xs font-bold uppercase tracking-widest">Loading Catalog...</p>
                    </div>
                  ) : products.length === 0 ? (
                    <div className="p-16 text-center text-stone-400 space-y-3">
                      <Tag className="h-12 w-12 text-stone-300 mx-auto" />
                      <p className="font-medium text-stone-600 text-sm">No products found.</p>
                    </div>
                  ) : (
                    <div className="overflow-x-auto">
                      <table className="w-full text-left border-collapse text-xs">
                        <thead>
                          <tr className="bg-stone-50 border-b border-stone-200 text-stone-500 text-[10px] uppercase tracking-wider font-bold">
                            <th className="py-4 px-6">Product</th>
                            <th className="py-4 px-6">Slug</th>
                            <th className="py-4 px-6">Weight</th>
                            <th className="py-4 px-6">Original</th>
                            <th className="py-4 px-6">Sale Price</th>
                            <th className="py-4 px-6 text-center">Actions</th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100 text-stone-600">
                          {products.map(prod => (
                            <tr key={prod.id} className="hover:bg-stone-50/50 transition-colors">
                              <td className="py-5 px-6 font-bold text-stone-850">{prod.name}</td>
                              <td className="py-5 px-6 font-mono text-stone-400">{prod.slug}</td>
                              <td className="py-5 px-6"><span className="bg-stone-100 px-2 py-1 rounded text-stone-600">{prod.weight}</span></td>
                              <td className="py-5 px-6 line-through text-rose-500">₹{prod.original_price}</td>
                              <td className="py-5 px-6 font-bold text-emerald-600">₹{prod.price}</td>
                              <td className="py-5 px-6 text-center">
                                <div className="flex items-center justify-center gap-2">
                                  <button onClick={() => openProductEdit(prod)}
                                    className="p-2 border border-stone-200 hover:border-[#5c2e91] hover:text-[#5c2e91] bg-white transition-all text-stone-400 cursor-pointer">
                                    <Edit2 className="h-3.5 w-3.5" />
                                  </button>
                                  <button onClick={() => handleProductDelete(prod.id)}
                                    className="p-2 border border-stone-200 hover:border-red-500 hover:text-red-500 bg-white transition-all text-stone-400 cursor-pointer">
                                    <Trash2 className="h-3.5 w-3.5" />
                                  </button>
                                </div>
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* GALLERY TAB */}
            {activeTab === "gallery" && (
              <div className="space-y-6 animate-fadeIn">
                <div className="flex justify-between items-center">
                  <h3 className="font-serif text-lg font-bold text-stone-900 uppercase">Gallery Archives</h3>
                  <Button onClick={openGalleryAdd}
                    className="bg-[#5c2e91] hover:bg-[#4a154b] text-white text-[10px] font-bold uppercase tracking-wider rounded-none px-4 py-5 flex items-center gap-1.5">
                    <Plus className="h-4 w-4" />Add Photo
                  </Button>
                </div>
                <div className="bg-white border border-stone-200 overflow-hidden shadow-sm">
                  {loadingGallery ? (
                    <div className="p-16 text-center text-stone-400">
                      <Loader2 className="h-8 w-8 text-[#d97706] animate-spin mx-auto" />
                      <p className="mt-2 text-xs font-bold uppercase tracking-widest">Loading Archives...</p>
                    </div>
                  ) : galleryItems.length === 0 ? (
                    <div className="p-16 text-center text-stone-400 space-y-3">
                      <ImageIcon className="h-12 w-12 text-stone-300 mx-auto" />
                      <p className="font-medium text-stone-600 text-sm">No photo records found.</p>
                    </div>
                  ) : (
                    <div className="overflow-x-auto">
                      <table className="w-full text-left border-collapse text-xs">
                        <thead>
                          <tr className="bg-stone-50 border-b border-stone-200 text-stone-500 text-[10px] uppercase tracking-wider font-bold">
                            <th className="py-4 px-6">Preview</th>
                            <th className="py-4 px-6">Title</th>
                            <th className="py-4 px-6">Category</th>
                            <th className="py-4 px-6">Description</th>
                            <th className="py-4 px-6 text-center">Actions</th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-stone-100 text-stone-600">
                          {galleryItems.map(item => (
                            <tr key={item.id} className="hover:bg-stone-50/50 transition-colors">
                              <td className="py-4 px-6">
                                <div className="h-12 w-20 bg-stone-100 border overflow-hidden">
                                  <img src={item.image} alt={item.title} className="object-cover h-full w-full" />
                                </div>
                              </td>
                              <td className="py-4 px-6 font-bold text-stone-850">{item.title}</td>
                              <td className="py-4 px-6"><span className="bg-stone-100 px-2 py-1 rounded text-stone-600 text-[10px] uppercase font-bold tracking-wide">{item.category}</span></td>
                              <td className="py-4 px-6 max-w-xs truncate text-stone-400 font-light">{item.description}</td>
                              <td className="py-4 px-6 text-center">
                                <div className="flex items-center justify-center gap-2">
                                  <button onClick={() => openGalleryEdit(item)}
                                    className="p-2 border border-stone-200 hover:border-[#5c2e91] hover:text-[#5c2e91] bg-white transition-all text-stone-400 cursor-pointer">
                                    <Edit2 className="h-3.5 w-3.5" />
                                  </button>
                                  <button onClick={() => handleGalleryDelete(item.id)}
                                    className="p-2 border border-stone-200 hover:border-red-500 hover:text-red-500 bg-white transition-all text-stone-400 cursor-pointer">
                                    <Trash2 className="h-3.5 w-3.5" />
                                  </button>
                                </div>
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  )}
                </div>
              </div>
            )}

            {/* PRODUCT MODAL */}
            {isProductModalOpen && (
              <div className="fixed inset-0 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center z-50 p-4">
                <Card className="bg-white border rounded-none w-full max-w-xl max-h-[90vh] overflow-y-auto shadow-2xl relative animate-scaleUp">
                  <div className="absolute top-0 inset-x-0 h-1 bg-[#5c2e91]" />
                  <CardContent className="p-6 space-y-5 text-xs text-stone-700">
                    <h4 className="font-serif text-base font-bold text-stone-950 uppercase border-b pb-2">
                      {editingProduct ? "Edit Product" : "Add New Product"}
                    </h4>
                    <form onSubmit={handleProductSubmit} className="space-y-4 font-sans">

                      <div>
                        <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Product Name</label>
                        <input type="text" required value={productForm.name}
                          onChange={e => setProductForm(p => ({ ...p, name: e.target.value }))}
                          className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2"
                          placeholder="SAFFRON - 10 Gram" />
                      </div>

                      <div className="grid grid-cols-3 gap-4">
                        <div>
                          <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Weight</label>
                          <input type="text" required value={productForm.weight}
                            onChange={e => setProductForm(p => ({ ...p, weight: e.target.value }))}
                            className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2"
                            placeholder="10 Gram" />
                        </div>
                        <div>
                          <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Original (₹)</label>
                          <input type="number" required value={productForm.original_price}
                            onChange={e => setProductForm(p => ({ ...p, original_price: e.target.value }))}
                            className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2"
                            placeholder="3200" />
                        </div>
                        <div>
                          <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Sale Price (₹)</label>
                          <input type="number" required value={productForm.price}
                            onChange={e => setProductForm(p => ({ ...p, price: e.target.value }))}
                            className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2"
                            placeholder="2000" />
                        </div>
                      </div>

                      <div>
                        <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">
                          Images {editingProduct && <span className="text-stone-300 normal-case font-normal">(pick new to replace existing)</span>}
                        </label>
                        <input
                          type="file"
                          accept="image/jpeg,image/png,image/webp"
                          multiple
                          required={!editingProduct}
                          onChange={e => {
                            const files = Array.from(e.target.files || []);
                            setProductImageFiles(files);
                            setProductImagePreviews(files.map(f => URL.createObjectURL(f)));
                          }}
                          className="w-full bg-stone-50 border border-stone-200 px-3 py-2 text-stone-600 text-xs cursor-pointer"
                        />
                        {productImagePreviews.length > 0 && (
                          <div className="flex gap-2 mt-2 flex-wrap">
                            {productImagePreviews.map((src, i) => (
                              <div key={i} className="h-16 w-20 border border-stone-200 overflow-hidden bg-stone-100">
                                <img src={src} alt="" className="object-cover h-full w-full" />
                              </div>
                            ))}
                          </div>
                        )}
                      </div>

                      <div>
                        <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Benefits (one per line)</label>
                        <textarea rows={4} required value={productForm.benefitsText}
                          onChange={e => setProductForm(p => ({ ...p, benefitsText: e.target.value }))}
                          className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2 resize-none"
                          placeholder="Helps regulating blood pressure" />
                      </div>

                      <div className="flex justify-end gap-2.5 pt-3">
                        <button type="button" onClick={() => setIsProductModalOpen(false)}
                          className="px-5 py-3 border border-stone-200 hover:bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-[10px] cursor-pointer">
                          Cancel
                        </button>
                        <Button type="submit"
                          className="bg-[#5c2e91] hover:bg-[#4a154b] text-white font-bold uppercase tracking-wider text-[10px] px-6 py-5 rounded-none">
                          Save Product
                        </Button>
                      </div>

                    </form>
                  </CardContent>
                </Card>
              </div>
            )}

            {/* GALLERY MODAL */}
            {isGalleryModalOpen && (
              <div className="fixed inset-0 bg-stone-900/60 backdrop-blur-xs flex items-center justify-center z-50 p-4">
                <Card className="bg-white border rounded-none w-full max-w-md max-h-[90vh] overflow-y-auto shadow-2xl relative animate-scaleUp">
                  <div className="absolute top-0 inset-x-0 h-1 bg-[#5c2e91]" />
                  <CardContent className="p-6 space-y-5 text-xs text-stone-700">
                    <h4 className="font-serif text-base font-bold text-stone-950 uppercase border-b pb-2">
                      {editingGallery ? "Edit Photo" : "Add New Photo"}
                    </h4>
                    <form onSubmit={handleGallerySubmit} className="space-y-4 font-sans">
                      <div>
                        <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Title</label>
                        <input type="text" required value={galleryForm.title}
                          onChange={e => setGalleryForm(p => ({ ...p, title: e.target.value }))}
                          className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2"
                          placeholder="Blooming Saffron Fields of Pampore" />
                      </div>
                      <div className="grid grid-cols-2 gap-4">
                        <div>
                          <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Category</label>
                          <select value={galleryForm.category}
                            onChange={e => setGalleryForm(p => ({ ...p, category: e.target.value }))}
                            className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2">
                            <option value="Fields">Fields</option>
                            <option value="Harvesting">Harvesting</option>
                            <option value="Processing">Processing</option>
                          </select>
                        </div>
                        {/* was: Image Path text input — now: file picker */}
                        <div className="col-span-2">
                          <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Image</label>
                          <input
                            type="file"
                            accept="image/jpeg,image/png,image/webp"
                            required={!editingGallery}
                            onChange={e => {
                              const file = e.target.files?.[0];
                              if (file) {
                                setGalleryImageFile(file);
                                setGalleryImagePreview(URL.createObjectURL(file));
                              }
                            }}
                            className="w-full bg-stone-50 border border-stone-200 px-3 py-2 text-stone-600 text-xs cursor-pointer"
                          />
                          {galleryImagePreview && (
                            <div className="mt-2 h-24 w-full border border-stone-200 overflow-hidden bg-stone-100">
                              <img src={galleryImagePreview} alt="Preview" className="object-cover h-full w-full" />
                            </div>
                          )}
                        </div>
                      </div>
                      <div>
                        <label className="text-[9px] text-stone-400 uppercase tracking-wider block font-bold mb-1">Description</label>
                        <textarea rows={4} required value={galleryForm.description}
                          onChange={e => setGalleryForm(p => ({ ...p, description: e.target.value }))}
                          className="w-full bg-stone-50 border border-stone-200 focus:border-[#5c2e91] outline-none px-3 py-2 resize-none"
                          placeholder="Describe the photograph..." />
                      </div>
                      <div className="flex justify-end gap-2.5 pt-3">
                        <button type="button" onClick={() => setIsGalleryModalOpen(false)}
                          className="px-5 py-3 border border-stone-200 hover:bg-stone-50 text-stone-600 font-bold uppercase tracking-wider text-[10px] cursor-pointer">
                          Cancel
                        </button>
                        <Button type="submit"
                          className="bg-[#5c2e91] hover:bg-[#4a154b] text-white font-bold uppercase tracking-wider text-[10px] px-6 py-5 rounded-none">
                          Save Photo
                        </Button>
                      </div>
                    </form>
                  </CardContent>
                </Card>
              </div>
            )}
          </div>
        )}
      </div>
    </AnimatePage>
  );
}
