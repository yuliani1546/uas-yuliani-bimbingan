export function formatTanggalPanjang(nilai) {
  if (!nilai) {
    return '-';
  }

  const tanggal = new Date(nilai);

  if (Number.isNaN(tanggal.getTime())) {
    return '-';
  }

  return new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(tanggal);
}
