import { computed } from 'vue';
import { useDaftarPengajuanKaprodi, pilihanStatus } from './useDaftarPengajuanKaprodi';
import { usePersetujuanPengajuan } from './usePersetujuanPengajuan';
import { usePenolakanPengajuan } from './usePenolakanPengajuan';

export function usePengajuanKaprodi() {
  const daftar = useDaftarPengajuanKaprodi();
  const ketergantunganAksi = {
    muatUlang: daftar.muatPengajuan,
    aturPesanAksi: daftar.aturPesanAksi,
  };
  const persetujuan = usePersetujuanPengajuan(ketergantunganAksi);
  const penolakan = usePenolakanPengajuan(ketergantunganAksi);

  const idDiproses = computed(
    () => persetujuan.idDiproses.value ?? penolakan.idDiproses.value,
  );
  const aksiDiproses = computed(() => {
    if (persetujuan.idDiproses.value !== null) {
      return 'setujui';
    }

    return penolakan.idDiproses.value !== null ? 'tolak' : '';
  });

  return {
    pilihanStatus,
    ...daftar,
    ...persetujuan,
    ...penolakan,
    idDiproses,
    aksiDiproses,
  };
}
