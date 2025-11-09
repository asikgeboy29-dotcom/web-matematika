<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rumus Layang-Layang</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
  <style>
    body {
      font-family: Arial, sans-serif;
    }
  </style>
</head>
<body>
  <div class="min-h-screen p-6 relative bg-gradient-to-b from-indigo-50 to-white">
    <div class="max-w-4xl mx-auto text-black font-extrabold italic">
      <h1 class="text-3xl mb-6 text-center">Rumus Layang-Layang</h1>

      <section class="mb-12">
        <h2 class="text-xl mb-2">Luas layang-layang</h2>
        <p class="mb-4 font-extrabold italic">
          d₁ adalah diagonal 1, d₂ adalah diagonal 2.<br />
          Kamu cukup mengalikan kedua diagonal lalu dibagi 2 ((d₁ × d₂) ÷ 2).
        </p>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="diagonal1Input"
            >Masukan nilai diagonal 1=</label
          >
          <input
            id="diagonal1Input"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-full sm:w-40 h-10 text-white px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="diagonal2Input"
            >Masukan nilai diagonal 2=</label
          >
          <input
            id="diagonal2Input"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-full sm:w-40 h-10 text-white px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-6">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="luasLayangHasil"
            >Hasil =</label
          >
          <input
            id="luasLayangHasil"
            type="text"
            class="rounded-full bg-blue-600 w-full sm:w-40 h-10 text-white px-3"
            readonly
            placeholder=""
          />
        </div>
      </section>

      <section>
        <h2 class="text-xl mb-2">Keliling layang-layang</h2>
        <p class="mb-4 font-extrabold italic">
          a adalah sisi 1, b adalah sisi 2.<br />
          Untuk menghitung keliling layang-layang, kamu menjumlahkan sisi 1 dan sisi 2 lalu dikalikan 2 (2 × (a + b)).
        </p>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisi1Input"
            >Masukan nilai sisi 1=</label
          >
          <input
            id="sisi1Input"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisi2Input"
            >Masukan nilai sisi 2=</label
          >
          <input
            id="sisi2Input"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="kelilingLayangHasil"
            >Hasil =</label
          >
          <input
            id="kelilingLayangHasil"
            type="text"
            class="rounded-full bg-green-500 w-full sm:w-40 h-10 text-white px-3"
            readonly
            placeholder=""
          />
        </div>
      </section>
    </div>
  </div>

  <script>
    const diagonal1Input = document.getElementById('diagonal1Input');
    const diagonal2Input = document.getElementById('diagonal2Input');
    const luasLayangHasil = document.getElementById('luasLayangHasil');

    const sisi1Input = document.getElementById('sisi1Input');
    const sisi2Input = document.getElementById('sisi2Input');
    const kelilingLayangHasil = document.getElementById('kelilingLayangHasil');

    function calculateLuasLayang() {
      const d1 = parseFloat(diagonal1Input.value);
      const d2 = parseFloat(diagonal2Input.value);
      if (!isNaN(d1) && d1 >= 0 && !isNaN(d2) && d2 >= 0) {
        const luas = (d1 * d2) / 2;
        luasLayangHasil.value = luas.toFixed(2);
      } else {
        luasLayangHasil.value = '';
      }
    }

    function calculateKelilingLayang() {
      const a = parseFloat(sisi1Input.value);
      const b = parseFloat(sisi2Input.value);
      if (!isNaN(a) && a >= 0 && !isNaN(b) && b >= 0) {
        const keliling = 2 * (a + b);
        kelilingLayangHasil.value = keliling.toFixed(2);
      } else {
        kelilingLayangHasil.value = '';
      }
    }

    diagonal1Input.addEventListener('input', calculateLuasLayang);
    diagonal2Input.addEventListener('input', calculateLuasLayang);

    sisi1Input.addEventListener('input', calculateKelilingLayang);
    sisi2Input.addEventListener('input', calculateKelilingLayang);
  </script>
</body>
</html>