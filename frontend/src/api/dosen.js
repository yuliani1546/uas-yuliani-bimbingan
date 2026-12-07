import client from './client';

export async function ambilDaftarDosen() {
  const respons = await client.get('/dosen');
  return respons.data.data;
}

export async function ubahKuotaDosen(dosenId, kuotaMaks) {
  const respons = await client.patch(`/dosen/${dosenId}/kuota`, { kuota_maks: kuotaMaks });
  return respons.data.data;
}
