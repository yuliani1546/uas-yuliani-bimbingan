const aturanField = {
  judul: {
    wajib: 'Judul wajib diisi.',
    batas: 200,
    pesanBatas: 'Judul maksimal 200 karakter.',
  },
  abstrak: {
    wajib: 'Abstrak wajib diisi.',
    minimal: 50,
    pesanMinimal: 'Abstrak minimal 50 karakter.',
  },
  latar_belakang: {
    wajib: 'Latar belakang wajib diisi.',
    minimal: 50,
    pesanMinimal: 'Latar belakang minimal 50 karakter.',
  },
  rumusan_masalah: {
    wajib: 'Rumusan masalah wajib diisi.',
    minimal: 20,
    pesanMinimal: 'Rumusan masalah minimal 20 karakter.',
  },
};

export function validasiIsian(isian) {
  const galat = {};

  for (const [nama, aturan] of Object.entries(aturanField)) {
    const nilai = isian[nama].trim();

    if (!nilai) {
      galat[nama] = aturan.wajib;
    } else if (aturan.batas && nilai.length > aturan.batas) {
      galat[nama] = aturan.pesanBatas;
    } else if (aturan.minimal && nilai.length < aturan.minimal) {
      galat[nama] = aturan.pesanMinimal;
    }
  }

  return galat;
}

export function petakanGalatValidasi(errors) {
  const galat = {};

  for (const nama of Object.keys(aturanField)) {
    if (errors[nama]?.[0]) {
      galat[nama] = errors[nama][0];
    }
  }

  return galat;
}
