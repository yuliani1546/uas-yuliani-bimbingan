import { ref } from 'vue';
import { tolakPengajuan } from '../api/pengajuan';
import { useToastStore } from '../stores/toast';
import { tanganiGalatPengajuan } from './galatPengajuanKaprodi';

export function usePenolakanPengajuan({ muatUlang, aturPesanAksi }) {
  const toastStore = useToastStore();
  const idDiproses = ref(null);
  const pengajuanAkanDitolak = ref(null);
  const sedangMenolak = ref(false);
  const galatTolak = ref('');

  function bukaDialogTolak(pengajuan) {
    if (idDiproses.value !== null) {
      return;
    }

    pengajuanAkanDitolak.value = pengajuan;
    galatTolak.value = '';
  }

  function tutupDialogTolak() {
    if (sedangMenolak.value) {
      return;
    }

    pengajuanAkanDitolak.value = null;
    galatTolak.value = '';
  }

  async function kirimPenolakan(alasan) {
    const pengajuan = pengajuanAkanDitolak.value;

    if (!pengajuan || sedangMenolak.value) {
      return;
    }

    sedangMenolak.value = true;
    idDiproses.value = pengajuan.id;
    aturPesanAksi('');
    galatTolak.value = '';

    try {
      await tolakPengajuan(pengajuan.id, alasan);
      pengajuanAkanDitolak.value = null;
      toastStore.tampilkan('Pengajuan ditolak.', 'success');
      await muatUlang({ tampilkanMemuat: false });
    } catch (kesalahan) {
      const respons = kesalahan.response;

      if (respons?.status === 422) {
        galatTolak.value =
          respons.data?.errors?.alasan?.[0] ??
          respons.data?.message ??
          'Alasan penolakan belum benar.';
      } else {
        pengajuanAkanDitolak.value = null;
        await tanganiGalatPengajuan(kesalahan, { muatUlang, aturPesanAksi, toastStore });
      }
    } finally {
      sedangMenolak.value = false;
      idDiproses.value = null;
    }
  }

  return {
    idDiproses,
    pengajuanAkanDitolak,
    sedangMenolak,
    galatTolak,
    bukaDialogTolak,
    tutupDialogTolak,
    kirimPenolakan,
  };
}
