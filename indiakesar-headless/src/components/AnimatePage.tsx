"use client";

import React from "react";

interface AnimatePageProps {
  children: React.ReactNode;
}

export default function AnimatePage({ children }: AnimatePageProps) {
  return (
    <div className="flex-1 flex flex-col w-full min-h-full animate-fade-in-up">
      {children}
    </div>
  );
}

