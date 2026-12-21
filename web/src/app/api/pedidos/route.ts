import { NextResponse } from "next/server";
import { prisma } from "@/lib/prisma";

export async function POST(req: Request) {
  const body = await req.json();
  const productId = Number(body.productId);
  const quantity = Math.max(1, Number(body.quantity) || 1);

  const product = await prisma.product.findUnique({ where: { id: productId } });
  if (!product) {
    return NextResponse.json({ error: "Producto no encontrado" }, { status: 404 });
  }

  const unitPrice = Number(product.price);
  const lineTotal = unitPrice * quantity;
  const orderNumber = `DG-${Date.now().toString(36).toUpperCase()}`;

  const order = await prisma.order.create({
    data: {
      orderNumber,
      status: "PENDING",
      customerName: String(body.customerName || "").trim(),
      customerEmail: String(body.customerEmail || "").trim(),
      customerPhone: body.customerPhone ? String(body.customerPhone) : null,
      company: body.company ? String(body.company) : null,
      notes: body.notes ? String(body.notes) : null,
      total: lineTotal,
      items: {
        create: [
          {
            productId: product.id,
            productName: product.name,
            quantity,
            unitPrice,
            lineTotal,
          },
        ],
      },
    },
  });

  return NextResponse.json({ ok: true, orderNumber: order.orderNumber });
}