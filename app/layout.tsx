import type { Metadata } from "next";
import { headers } from "next/headers";
import "./globals.css";

export async function generateMetadata(): Promise<Metadata> {
  const requestHeaders = await headers();
  const host = requestHeaders.get("x-forwarded-host") ?? requestHeaders.get("host");
  const protocol = requestHeaders.get("x-forwarded-proto") ?? "https";
  const base = new URL(host ? `${protocol}://${host}` : "http://localhost:3000");
  const image = new URL("/og.png", base).toString();

  return {
    metadataBase: base,
    title: "Kennedy Adosibe Awine — Software Developer",
    description:
      "Software developer building practical systems across web, Android, networking and cybersecurity.",
    openGraph: {
      title: "Kennedy Adosibe Awine — Software Developer",
      description: "Building practical, secure systems.",
      type: "website",
      images: [{ url: image, width: 1200, height: 630, alt: "Kennedy Adosibe Awine portfolio" }],
    },
    twitter: {
      card: "summary_large_image",
      title: "Kennedy Adosibe Awine — Software Developer",
      description: "Building practical, secure systems.",
      images: [image],
    },
  };
}

export default function RootLayout({
  children,
}: Readonly<{ children: React.ReactNode }>) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
