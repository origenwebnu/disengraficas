import Link from "next/link";
import { redirect } from "next/navigation";
import { getAdminSession } from "@/lib/auth";
import { prisma } from "@/lib/prisma";
import { OrderStatusSelect } from "@/components/order-status-select";

export const dynamic = "force-dynamic";

export default async function AdminPedidosPage() {
  const session = await getAdminSession();
  if (!session) redirect("/admin");

  const orders = await prisma.order.findMany({
    orderBy: { createdAt: "desc" },
    include: { items: true },
  });

  return (
    <div className="mx-auto max-w-6xl px-4 py-10">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h1 className="text-2xl font-bold">Pedidos</h1>
          <p className="text-sm text-neutral-600">
            Sesión: {session.email}
          </p>
        </div>
        <div className="flex gap-3 text-sm">
          <Link href="/admin/productos" className="text-brand-600">
            Productos
          </Link>
          <Link href="/" className="text-neutral-600">
            Ver tienda
          </Link>
        </div>
      </div>

      <div className="mt-8 overflow-x-auto rounded-xl border bg-white shadow-sm">
        <table className="min-w-full text-left text-sm">
          <thead className="border-b bg-brand-50 text-brand-900">
            <tr>
              <th className="px-4 py-3">Pedido</th>
              <th className="px-4 py-3">Cliente</th>
              <th className="px-4 py-3">Total</th>
              <th className="px-4 py-3">Estado</th>
              <th className="px-4 py-3">Fecha</th>
            </tr>
          </thead>
          <tbody>
            {orders.length === 0 ? (
              <tr>
                <td colSpan={5} className="px-4 py-8 text-neutral-500">
                  No hay pedidos aún. Los nuevos aparecerán cuando los clientes
                  envíen solicitudes desde el catálogo.
                </td>
              </tr>
            ) : (
              orders.map((o) => (
                <tr key={o.id} className="border-b last:border-0">
                  <td className="px-4 py-3 font-medium">{o.orderNumber}</td>
                  <td className="px-4 py-3">
                    <div>{o.customerName}</div>
                    <div className="text-neutral-500">{o.customerEmail}</div>
                    <div className="text-xs text-neutral-400">
                      {o.items.map((i) => `${i.quantity}× ${i.productName}`).join(", ")}
                    </div>
                  </td>
                  <td className="px-4 py-3">
                    ${Number(o.total).toLocaleString("es-CO")}
                  </td>
                  <td className="px-4 py-3">
                    <OrderStatusSelect orderId={o.id} status={o.status} />
                  </td>
                  <td className="px-4 py-3 text-neutral-500">
                    {o.createdAt.toLocaleDateString("es-CO")}
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}