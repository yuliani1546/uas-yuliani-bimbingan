import client from './client';

export async function ambilPengajuanSaya() {
  const respons = await client.get('/pengajuan/saya');
  return respons.data.data;
}

export async function ajukanPengajuan(isian) {
  const respons = await client.post('/pengajuan', isian);
  return respons.data.data;
}

export async function batalkanPengajuan(pengajuanId) {
  const respons = await client.post(`/pengajuan/${pengajuanId}/batal`);
  return respons.data.data;
}

export async function ambilDaftarPengajuan(filter = {}) {
  const respons = await client.get('/pengajuan', { params: filter });
  return respons.data.data;
}

export async function setujuiPengajuan(pengajuanId) {
  const respons = await client.post(`/pengajuan/${pengajuanId}/setujui`);
  return respons.data.data;
}

export async function tolakPengajuan(pengajuanId, alasan) {
  const respons = await client.post(`/pengajuan/${pengajuanId}/tolak`, { alasan });
  return respons.data.data;
}
