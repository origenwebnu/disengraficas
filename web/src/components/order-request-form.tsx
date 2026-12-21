"use client";

import { useState } from "react";

type Props = {
  productId: number;
  productName: string;
  unitPrice: number;
};

export function OrderRequestForm({ productId, productName, unitPrice }: Props) {
  const [status, setStatus] = useState<"idle" | "loading" | "ok" | "err">(
    "idle",
  );

  async function onSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setStatus("loading");
    const fd = new FormData(e.currentTarget);
    const body = {
      productId,
      quantity: Number(fd.get("quantity") || 1),
      customerName: String(fd.get("customerName") || ""),
      customerEmail: String(fd.get("customerEmail") || ""),
      customerPhone: String(fd.get("customerPhone") || ""),
      company: String(fd.get("company") || ""),
      notes: String(fd.get("notes") || ""),
    };
    const res = await fetch("/api/pedidos", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body),
    });
    setStatus(res.ok ? "ok" : "err");
    if (res.ok) e.currentTarget.reset();
  }

  return (
    <form onSubmit={onSubmit} className="mt-4 space-y-4">
      <input type="hidden" name="productName" value={productName} />
      <div className="grid gap-4 sm:grid-cols-2">
        <label className="block text-sm">
          <span className="font-medium">Nombre *</span>
          <input
            name="customerName"
            required
            className="mt-1 w-full rounded-lg border border-brand-200 px-3 py-2"
          />
        </label>
        <label className="block text-sm">
          <span className="font-medium">Correo *</span>
          <input
            name="customerEmail"
            type="email"
            required
            className="mt-1 w-full rounded-lg border border-brand-200 px-3 py-2"
          />
        </label>
        <label className="block text-sm">
          <span className="font-medium">Teléfono</span>
          <input
            name="customerPhone"
            className="mt-1 w-full rounded-lg border border-brand-200 px-3 py-2"
          />
        </label>
        <label className="block text-sm">
          <span className="font-medium">Empresa</span>
          <input
            name="company"
            className="mt-1 w-full rounded-lg border border-brand-200 px-3 py-2"
          />
        </label>
      </div>
      <label className="block text-sm">
        <span className="font-medium">Cantidad *</span>
        <input
          name="quantity"
          type="number"
          min={1}
          defaultValue={1}
          required
          className="mt-1 w-32 rounded-lg border border-brand-200 px-3 py-2"
        />
      </label>
      <label className="block text-sm">
        <span className="font-medium">Notas del pedido</span>
        <textarea
          name="notes"
          rows={3}
          placeholder={`Producto: ${productName}${unitPrice > 0 ? ` · ref. $${unitPrice.toLocaleString("es-CO")}` : ""}`}
          className="mt-1 w-full rounded-lg border border-brand-200 px-3 py-2"
        />
      </label>
      <button
        type="submit"
        disabled={status === "loading"}
        className="rounded-full bg-brand-500 px-6 py-3 text-sm font-semibold text-white hover:bg-brand-600 disabled:opacity-60"
      >
        {status === "loading" ? "Enviando…" : "Enviar solicitud"}
      </button>
      {status === "ok" ? (
        <p className="text-sm font-medium text-brand-700">
          Recibimos tu solicitud. Te contactaremos pronto.
        </p>
      ) : null}
      {status === "err" ? (
        <p className="text-sm text-red-600">No se pudo enviar. Intenta de nuevo.</p>
      ) : null}
    </form>
  );
}