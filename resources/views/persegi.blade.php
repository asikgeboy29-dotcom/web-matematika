<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Rumus Persegi</title>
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
  <div
    class="min-h-screen bg-cover bg-center p-6"
    style="background-image: url('')"
  >
    <div class="max-w-4xl mx-auto text-black font-extrabold italic">
      <h1 class="text-3xl mb-6">Rumus persegi</h1>

      <section class="mb-10">
        <h2 class="text-xl mb-2">Luas persegi</h2>
        <p class="mb-4 font-extrabold italic">
          s adalah panjang sisi persegi.<br />
          kamu cukup mengalikan panjang sisi persegi dengan dirinya sendiri
          (sisi × sisi).
        </p>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="luasInput"
            >Masukan nilai=</label
          >
          <input
            id="luasInput"
            type="number"
            min="0"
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
        <h2 class="text-xl mb-2">keliling persegi</h2>
        <p class="mb-4 font-extrabold italic">
          s adalah panjang sisi persegi.<br />
          Untuk menghitung keliling persegi, kamu mengalikan panjang sisi dengan
          sisi x sisi x sisi x sisi (karena persegi memiliki 4 sisi yang sama panjang).
        </p>
        <div class="flex items-center mb-3">
          <label class="w-32 font-extrabold italic" for="kelilingInput"
            >Masukan nilai=</label
          >
          <input
            id="kelilingInput"
            type="number"
            min="0"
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
    const luasInput = document.getElementById('luasInput');
    const luasHasil = document.getElementById('luasHasil');
    const kelilingInput = document.getElementById('kelilingInput');
    const kelilingHasil = document.getElementById('kelilingHasil');

    luasInput.addEventListener('input', () => {
      const s = parseFloat(luasInput.value);
      if (!isNaN(s) && s >= 0) {
        luasHasil.value = (s * s).toFixed(2);
      } else {
        luasHasil.value = '';
      }
    });

    kelilingInput.addEventListener('input', () => {
      const s = parseFloat(kelilingInput.value);
      if (!isNaN(s) && s >= 0) {
        // Update formula to sisi x sisi x sisi x sisi (s^4)
        kelilingHasil.value = (s * s * s * s).toFixed(2);
      } else {
        kelilingHasil.value = '';
      }
    });

  </script>
</body>
</html>