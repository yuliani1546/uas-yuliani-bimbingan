import { ref } from 'vue';
import { setujuiPengajuan } from '../api/pengajuan';
import { useToastStore } from '../stores/toast';
import { tanganiGalatPengajuan } from './galatPengajuanKaprodi';

export function usePersetujuanPengajuan({ muatUlang, aturPesanAksi }) {
  const toastStore = useToastStore();
  const idDiproses = ref(null);

  async function setujuiPengajuanMasuk(pengajuan) {
    if (idDiproses.value !== null) {
      return;
    }

    idDiproses.value = pengajuan.id;
    aturPesanAksi('');

    try {
      await setujuiPengajuan(pengajuan.id);
      toastStore.tampilkan('Pengajuan disetujui.', 'success');
      await muatUlang({ tampilkanMemuat: false });
    } catch (kesalahan) {
      await tanganiGalatPengajuan(kesalahan, { muatUlang, aturPesanAksi, toastStore });
    } finally {
      idDiproses.value = null;
    }
  }

  return { idDiproses, setujuiPengajuanMasuk };
}
