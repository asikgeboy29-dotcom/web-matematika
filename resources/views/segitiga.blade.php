<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rumus Segitiga</title>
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
  <div class="min-h-screen p-6 relative">
    <div class="max-w-4xl mx-auto text-black font-extrabold italic">
      <h1 class="text-3xl mb-6">Rumus segitiga</h1>

      <section class="mb-10">
        <h2 class="text-xl mb-2">Luas segitiga</h2>
        <p class="mb-4 font-extrabold italic">
          a adalah alas segitiga, t adalah tinggi segitiga.<br />
          kamu cukup mengalikan ½ × alas × tinggi (½ × a × t).
        </p>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="alasInput"
            >Masukan nilai alas=</label
          >
          <input
            id="alasInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-40 h-10 text-white px-3"
          />
        </div>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="tinggiInput"
            >Masukan nilai tinggi=</label
          >
          <input
            id="tinggiInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-blue-900 w-40 h-10 text-white px-3"
          />
        </div>
        <div class="flex items-center mb-6">
          <label class="w-32 font-extrabold italic" for="luasHasil"
            >Hasil =</label
          >
          <input
            id="luasHasil"
            type="text"
            class="rounded-full bg-blue-600 w-40 h-10 text-white px-3"
            readonly
          />
        </div>
      </section>

      <section>
        <h2 class="text-xl mb-2">Keliling segitiga</h2>
        <p class="mb-4 font-extrabold italic">
          a, b, dan c adalah panjang sisi segitiga.<br />
          Untuk menghitung keliling segitiga, kamu menjumlahkan ketiga sisi (a + b + c).
        </p>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="sisiAInput"
            >Masukan nilai sisi a=</label
          >
          <input
            id="sisiAInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-40 h-10 px-3"
          />
        </div>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="sisiBInput"
            >Masukan nilai sisi b=</label
          >
          <input
            id="sisiBInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-40 h-10 px-3"
          />
        </div>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="sisiCInput"
            >Masukan nilai sisi c=</label
          >
          <input
            id="sisiCInput"
            type="number"
            min="0"
            step="any"
            class="rounded-full bg-yellow-300 w-40 h-10 px-3"
          />
        </div>
        <div class="flex items-center">
          <label class="w-32 font-extrabold italic" for="kelilingHasil"
            >Hasil =</label
          >
          <input
            id="kelilingHasil"
            type="text"
            class="rounded-full bg-green-500 w-40 h-10 text-white px-3"
            readonly
          />
        </div>
      </section>
    </div>
  </div>

  <script>
    const alasInput = document.getElementById('alasInput');
    const tinggiInput = document.getElementById('tinggiInput');
    const luasHasil = document.getElementById('luasHasil');

    const sisiAInput = document.getElementById('sisiAInput');
    const sisiBInput = document.getElementById('sisiBInput');
    const sisiCInput = document.getElementById('sisiCInput');
    const kelilingHasil = document.getElementById('kelilingHasil');

    function calculateLuas() {
      const a = parseFloat(alasInput.value);
      const t = parseFloat(tinggiInput.value);
      if (!isNaN(a) && a >= 0 && !isNaN(t) && t >= 0) {
        const luas = 0.5 * a * t;
        luasHasil.value = luas.toFixed(2);
      } else {
        luasHasil.value = '';
      }
    }

    function calculateKeliling() {
      const a = parseFloat(sisiAInput.value);
      const b = parseFloat(sisiBInput.value);
      const c = parseFloat(sisiCInput.value);
      if (
        !isNaN(a) && a >= 0 &&
        !isNaN(b) && b >= 0 &&
        !isNaN(c) && c >= 0
      ) {
        const keliling = a + b + c;
        kelilingHasil.value = keliling.toFixed(2);
      } else {
        kelilingHasil.value = '';
      }
    }

    alasInput.addEventListener('input', calculateLuas);
    tinggiInput.addEventListener('input', calculateLuas);

    sisiAInput.addEventListener('input', calculateKeliling);
    sisiBInput.addEventListener('input', calculateKeliling);
    sisiCInput.addEventListener('input', calculateKeliling);
  </script>
</body>
</html>