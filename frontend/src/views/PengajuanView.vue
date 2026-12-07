<script setup>
import { onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import AppLayout from '../layouts/AppLayout.vue';
import FormUsulan from '../components/FormUsulan.vue';
import KeadaanPengajuan from '../components/KeadaanPengajuan.vue';
import KepalaPengajuan from '../components/KepalaPengajuan.vue';
import PemilihDosen from '../components/PemilihDosen.vue';
import { ambilDaftarDosen } from '../api/dosen';
import { ajukanPengajuan } from '../api/pengajuan';
import { useToastStore } from '../stores/toast';
import { petakanGalatValidasi, validasiIsian } from '../utils/validasiPengajuan';

const router = useRouter();
const toastStore = useToastStore();

const daftarDosen = ref([]);
const dosenTerpilih = ref(null);
const langkah = ref(1);
const sedangMemuat = ref(true);
const pesanMuat = ref('');
const sedangMengirim = ref(false);
const pesanGalat = ref('');
const galatField = ref({});
const isian = reactive({
  judul: '',
  abstrak: '',
  latar_belakang: '',
  rumusan_masalah: '',
});

async function muatDosen() {
  sedangMemuat.value = true;
  pesanMuat.value = '';

  try {
    daftarDosen.value = await ambilDaftarDosen();
  } catch (kesalahan) {
    pesanMuat.value =
      kesalahan.response?.data?.message ??
      'Tidak dapat memuat daftar dosen. Periksa koneksi lalu coba lagi.';
  } finally {
    sedangMemuat.value = false;
  }
}

function pilihDosen(dosen) {
  if (dosen.penuh) {
    return;
  }

  dosenTerpilih.value = dosen;
  pesanGalat.value = '';
}

function lanjutKeUsulan() {
  if (!dosenTerpilih.value) {
    return;
  }

  pesanGalat.value = '';
  galatField.value = {};
  langkah.value = 2;
}

function kembaliKeDosen() {
  pesanGalat.value = '';
  langkah.value = 1;
}

function ubahIsian(nama, nilai) {
  isian[nama] = nilai;

  if (galatField.value[nama]) {
    galatField.value = { ...galatField.value, [nama]: '' };
  }
}

function validasiForm() {
  galatField.value = validasiIsian(isian);
  return Object.keys(galatField.value).length === 0;
}

function terapkanGalatValidasi(errors) {
  galatField.value = petakanGalatValidasi(errors);

  if (errors.dosen_id?.[0]) {
    pesanGalat.value = errors.dosen_id[0];
  }
}

async function kirimPengajuan() {
  if (sedangMengirim.value || !dosenTerpilih.value) {
    return;
  }

  pesanGalat.value = '';

  if (!validasiForm()) {
    return;
  }

  sedangMengirim.value = true;

  try {
    await ajukanPengajuan({
      dosen_id: dosenTerpilih.value.id,
      judul: isian.judul.trim(),
      abstrak: isian.abstrak.trim(),
      latar_belakang: isian.latar_belakang.trim(),
      rumusan_masalah: isian.rumusan_masalah.trim(),
    });

    toastStore.tampilkan('Pengajuan terkirim', 'success');
    await router.push('/status');
  } catch (kesalahan) {
    const respons = kesalahan.response;

    if (respons?.status === 422) {
      terapkanGalatValidasi(respons.data?.errors ?? {});
      pesanGalat.value = respons.data?.message ?? 'Isian belum benar.';
    } else {
      pesanGalat.value =
        respons?.data?.message ?? 'Pengajuan gagal dikirim. Periksa koneksi lalu coba lagi.';
    }
  } finally {
    sedangMengirim.value = false;
  }
}

onMounted(muatDosen);
</script>

<template>
  <AppLayout>
    <div class="pengajuan-page">
      <KepalaPengajuan :langkah="langkah" />

      <KeadaanPengajuan
        v-if="sedangMemuat || pesanMuat || daftarDosen.length === 0"
        :sedang-memuat="sedangMemuat"
        :pesan-galat="pesanMuat"
        @muat-ulang="muatDosen"
      />

      <template v-else>
        <PemilihDosen
          v-if="langkah === 1"
          :daftar-dosen="daftarDosen"
          :dosen-terpilih="dosenTerpilih"
          @pilih="pilihDosen"
          @lanjut="lanjutKeUsulan"
        />

        <FormUsulan
          v-else-if="dosenTerpilih"
          :dosen="dosenTerpilih"
          :isian="isian"
          :galat-field="galatField"
          :pesan-galat="pesanGalat"
          :sedang-mengirim="sedangMengirim"
          @ubah="ubahIsian"
          @kembali="kembaliKeDosen"
          @kirim="kirimPengajuan"
        />
      </template>
    </div>
  </AppLayout>
</template>

<style src="../styles/pengajuan.css"></style>
<style src="../styles/pengajuan-panel.css"></style>
