import client from './client';

export async function masuk(kredensial) {
  const respons = await client.post('/login', kredensial);
  return respons.data.data;
}

export async function keluar() {
  await client.post('/logout');
}

export async function ambilProfil() {
  const respons = await client.get('/me');
  return respons.data.data;
}
