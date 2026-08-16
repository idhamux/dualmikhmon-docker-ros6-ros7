#!/bin/bash

echo "Memeriksa status login Docker Hub..."
# Note: You must be logged in to Docker Hub for the push to succeed.
# Run 'docker login' manually before running this script if it fails.

echo "Menyiapkan Docker Buildx untuk multi-architecture..."
# Create a new builder instance (or use existing)
docker buildx create --use --name mikhmon-builder 2>/dev/null || true
docker buildx inspect --bootstrap

echo "Memulai proses Build & Push image multi-architecture (x86_64, ARM64, ARMv7)..."
echo "Target Repositori: idhamux/dualmikhmon:latest"

# Build and Push
docker buildx build --platform linux/amd64,linux/arm64,linux/arm/v7 \
  -t idhamux/dualmikhmon:latest \
  --push .

if [ $? -eq 0 ]; then
    echo "================================================================"
    echo "✅ SUKSES: Image berhasil di-build dan di-push ke Docker Hub!"
    echo "Anda sekarang bisa menjalankan perintah:"
    echo "docker run -d -p 8080:80 idhamux/dualmikhmon:latest"
    echo "Di server manapun (baik VPS Intel/AMD, Raspberry Pi, ataupun STB/ARM)!"
    echo "================================================================"
else
    echo "❌ GAGAL: Terjadi kesalahan saat build/push."
    echo "Pastikan Anda sudah login menggunakan perintah: docker login"
fi
