<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rumus Trapesium</title>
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
  <div class="min-h-screen p-6 relative bg-gradient-to-b from-yellow-50 to-white">
    <div class="max-w-4xl mx-auto text-black font-extrabold italic">
      <h1 class="text-3xl mb-6 text-center">Rumus Trapesium</h1>

      <section class="mb-12">
        <h2 class="text-xl mb-2">Luas trapesium</h2>
        <p class="mb-4 font-extrabold italic">
          a dan b adalah panjang sisi sejajar, t adalah tinggi.<br />
          Kamu cukup menjumlahkan sisi sejajar lalu dikalikan tinggi dan dibagi 2 (((a + b) × t) ÷ 2).
        </p>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiAInput"
            >Masukan nilai sisi a=</label
          >
          <input
            id="sisiAInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-full sm:w-40 h-10 text-white px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiBInput"
            >Masukan nilai sisi b=</label
          >
          <input
            id="sisiBInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-full sm:w-40 h-10 text-white px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-6">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="tinggiInput"
            >Masukan nilai tinggi=</label
          >
          <input
            id="tinggiInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-full sm:w-40 h-10 text-white px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-6">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="luasTrapesiumHasil"
            >Hasil =</label
          >
          <input
            id="luasTrapesiumHasil"
            type="text"
            class="rounded-full bg-blue-600 w-full sm:w-40 h-10 text-white px-3"
            readonly
            placeholder=""
          />
        </div>
      </section>

      <section>
        <h2 class="text-xl mb-2">Keliling trapesium</h2>
        <p class="mb-4 font-extrabold italic">
          a, b, c, dan d adalah panjang keempat sisi trapesium.<br />
          Untuk menghitung keliling trapesium, kamu cukup menjumlahkan semua sisi (a + b + c + d).
        </p>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiAKelilingInput"
            >Masukan nilai sisi a=</label
          >
          <input
            id="sisiAKelilingInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiBKelilingInput"
            >Masukan nilai sisi b=</label
          >
          <input
            id="sisiBKelilingInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-3">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiCKelilingInput"
            >Masukan nilai sisi c=</label
          >
          <input
            id="sisiCKelilingInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center mb-6">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="sisiDKelilingInput"
            >Masukan nilai sisi d=</label
          >
          <input
            id="sisiDKelilingInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-full sm:w-40 h-10 px-3"
            placeholder=""
          />
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center">
          <label class="w-full sm:w-40 font-extrabold italic mb-2 sm:mb-0" for="kelilingTrapesiumHasil"
            >Hasil =</label
          >
          <input
            id="kelilingTrapesiumHasil"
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
    const sisiAInput = document.getElementById('sisiAInput');
    const sisiBInput = document.getElementById('sisiBInput');
    const tinggiInput = document.getElementById('tinggiInput');
    const luasTrapesiumHasil = document.getElementById('luasTrapesiumHasil');

    const sisiAKelilingInput = document.getElementById('sisiAKelilingInput');
    const sisiBKelilingInput = document.getElementById('sisiBKelilingInput');
    const sisiCKelilingInput = document.getElementById('sisiCKelilingInput');
    const sisiDKelilingInput = document.getElementById('sisiDKelilingInput');
    const kelilingTrapesiumHasil = document.getElementById('kelilingTrapesiumHasil');

    function calculateLuasTrapesium() {
      const a = parseFloat(sisiAInput.value);
      const b = parseFloat(sisiBInput.value);
      const t = parseFloat(tinggiInput.value);
      if (!isNaN(a) && a >= 0 && !isNaN(b) && b >= 0 && !isNaN(t) && t >= 0) {
        const luas = ((a + b) * t) / 2;
        luasTrapesiumHasil.value = luas.toFixed(2);
      } else {
        luasTrapesiumHasil.value = '';
      }
    }

    function calculateKelilingTrapesium() {
      const a = parseFloat(sisiAKelilingInput.value);
      const b = parseFloat(sisiBKelilingInput.value);
      const c = parseFloat(sisiCKelilingInput.value);
      const d = parseFloat(sisiDKelilingInput.value);
      if (
        !isNaN(a) && a >= 0 &&
        !isNaN(b) && b >= 0 &&
        !isNaN(c) && c >= 0 &&
        !isNaN(d) && d >= 0
      ) {
        const keliling = a + b + c + d;
        kelilingTrapesiumHasil.value = keliling.toFixed(2);
      } else {
        kelilingTrapesiumHasil.value = '';
      }
    }

    sisiAInput.addEventListener('input', calculateLuasTrapesium);
    sisiBInput.addEventListener('input', calculateLuasTrapesium);
    tinggiInput.addEventListener('input', calculateLuasTrapesium);

    sisiAKelilingInput.addEventListener('input', calculateKelilingTrapesium);
    sisiBKelilingInput.addEventListener('input', calculateKelilingTrapesium);
    sisiCKelilingInput.addEventListener('input', calculateKelilingTrapesium);
    sisiDKelilingInput.addEventListener('input', calculateKelilingTrapesium);
  </script>
</body>
</html> 