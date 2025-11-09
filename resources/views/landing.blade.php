<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Maniak Matematika</title>
  <link rel="stylesheet" href="/css/style.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>
<body class="bg-blue-100` text-gray-800">
<header class="flex justify-between items-center px-6 py-4 bg-white shadow">
  <div class="flex items-center gap-3">
    <img src="https://img.icons8.com/ios-filled/50/calculator.png" alt="logo" class="w-8 h-8" />
    <div class="text-xl font-bold">Maniak</div>
  </div>
  <nav class="flex gap-4">
    <a href="#datar" class="hover:underline">Bangun Datar</a>
    <a href="#ruang" class="hover:underline">Bangun Ruang</a>
  </nav>
</header>

<section class="bg-blue-100 py-10 pt-[100px] text-center">
  <h1 class="text-2xl md:text-3xl font-semibold">BELAJAR MATEMATIKA DENGAN MUDAH DAN MENYENANGKAN</h1>
</section>



  <section id="datar" class="py-8 bg-blue-100">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl font-bold mb-6 text-center">Pilih Bangun Datar</h2>
    
    <!-- Grid wrapper -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      
      <!-- Card + Modal Lingkaran -->
      <div x-data="lingkaranModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
        <div class="text-xl font-semibold mb-4 text-center">Lingkaran</div>
        <img src="{{ asset('images/2.svg') }}" alt="Lingkaran"
             class="mx-auto mb-4 w-24 h-24 object-contain" />
        <button @click="open = true"
                class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
          Lihat Rumus
        </button>

          <!-- Modal Overlay -->
          <div x-show="open" x-transition.opacity
              class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <!-- Modal Box -->
            <div @click.away="open = false" x-transition.scale
                class="bg-white rounded-2xl p-8 w-full max-w-xl mx-4 shadow-2xl">
              <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Lingkaran</h3>

              <!-- Rumus -->
              <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
                <li><strong>Keliling</strong>: <code>K = 2 &pi; r</code></li>
                <li><strong>Luas</strong>: <code>L = &pi; r<sup>2</sup></code></li>
              </ul>

              <!-- Input & Hasil -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Input r -->
                <div>
                  <label class="block mb-1 font-medium">Jari-jari (r):</label>
                  <input type="number" min="0" step="any" x-model.number="r"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                        placeholder="Masukkan nilai r">
                </div>
                <!-- Output -->
                <div>
                  <label class="block mb-1 font-medium">Hasil:</label>
                  <div class="space-y-2 text-lg text-gray-800">
                    <div>Keliling: <span x-text="keliling"></span></div>
                    <div>Luas: <span x-text="luas"></span></div>
                  </div>
                </div>
              </div>

              <!-- <div class="hori width-100"> -->
                <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
            </div>
          </div>
        </div>
        <script>
  function lingkaranModal() {
    return {
      open: false,
      r: null,
      get keliling() {
        return (this.r >= 0)
          ? (2 * Math.PI * this.r).toFixed(2)
          : '-';
      },
      get luas() {
        return (this.r >= 0)
          ? (Math.PI * this.r * this.r).toFixed(2)
          : '-';
      },
          reset() {
        this.r = null;
          }
    }
  }
</script>
        <!--persegi panjang-->
<div x-data="persegiPanjangModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Persegi Panjang</div>
  <img src="{{ asset('images/4.svg') }}" alt="Persegi Panjang"
       class="mx-auto mb-4 w-24 h-24 object-contain" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal Overlay -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <!-- Modal Box -->
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-xl mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Persegi Panjang</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Keliling</strong>: <code>K = 2 &times; (p + l)</code></li>
        <li><strong>Luas</strong>: <code>L = p &times; l</code></li>
      </ul>

      <!-- Input & Hasil -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Input Panjang -->
        <div>
          <label class="block mb-1 font-medium">Panjang (p):</label>
          <input type="number" min="0" step="any" x-model.number="p"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan nilai p">
        </div>
        <!-- Input Lebar -->
        <div>
          <label class="block mb-1 font-medium">Lebar (l):</label>
          <input type="number" min="0" step="any" x-model.number="l"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan nilai l">
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Keliling: <span x-text="keliling"></span></div>
        <div>Luas: <span x-text="luas"></span></div>
      </div>

                        <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>
<!--persegi panjang-->
<script>
  function persegiPanjangModal() {
    return {
      open: false,
      p: null,
      l: null,
      get keliling() {
        if (this.p == null || this.l == null || this.p < 0 || this.l < 0) return '-';
        return (2 * (this.p + this.l)).toFixed(2);
      },
      get luas() {
        if (this.p == null || this.l == null || this.p < 0 || this.l < 0) return '-';
        return (this.p * this.l).toFixed(2);
        
      
            },
          reset() {
        this.p = null;
        this.l = null;
          }
    } 
  }
</script>
      <!--persegi-->
<div x-data="persegiModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Persegi</div>
  <img src="{{ asset('images/3.svg') }}" alt="Persegi"
       class="mx-auto mb-4 w-24 h-24 object-contain" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal Overlay -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <!-- Modal Box -->
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-xl mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Persegi</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Keliling</strong>: <code>K = 4 &times; s</code></li>
        <li><strong>Luas</strong>: <code>L = s<sup>2</sup></code></li>
      </ul>

      <!-- Input & Hasil -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Input Sisi -->
        <div>
          <label class="block mb-1 font-medium">Sisi (s):</label>
          <input type="number" min="0" step="any" x-model.number="s"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan panjang sisi">
        </div>
        <!-- Output -->
        <div>
          <label class="block mb-1 font-medium">Hasil:</label>
          <div class="space-y-2 text-lg text-gray-800">
            <div>Keliling: <span x-text="keliling"></span></div>
            <div>Luas: <span x-text="luas"></span></div>
          </div>
        </div>
      </div>

    <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>
<!-- Persegi -->
<script>
  function persegiModal() {
    return {
      open: false,
      s: null,
      get keliling() {
        if (this.s == null || this.s < 0) return '-';
        return (4 * this.s).toFixed(2);
      },
      get luas() {
        if (this.s == null || this.s < 0) return '-';
        return (this.s * this.s).toFixed(2);
      },
      reset() {
        this.s = null;
          }
    }
  }
</script>
      <!--segitiga-->
<!-- Segitiga -->
<div x-data="segitigaModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Segitiga</div>
  <img src="{{ asset('images/5.svg') }}" alt="Segitiga"
       class="mx-auto mb-4 w-24 h-24 object-contain" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Segitiga</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Keliling</strong>: <code>K = a + b + c</code></li>
        <li><strong>Luas</strong>:  
          <code>L = √[s·(s − a)·(s − b)·(s − c)]</code> <br>
          <small class="text-sm">(dengan s = (a + b + c) / 2)</small>
        </li>
      </ul>

      <!-- Input Sisi -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div>
          <label class="block mb-1 font-medium">Sisi a:</label>
          <input type="number" min="0" step="any" x-model.number="a"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan a">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi b:</label>
          <input type="number" min="0" step="any" x-model.number="b"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan b">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi c:</label>
          <input type="number" min="0" step="any" x-model.number="c"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan c">
        </div>
      </div>

      <!-- Hasil -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Keliling: <span x-text="keliling"></span></div>
        <div>Luas: <span x-text="luas"></span></div>
      </div>

       <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<script>
  function segitigaModal() {
    return {
      open: false,
      a: null,
      b: null,
      c: null,
      get keliling() {
        return (this.a != null && this.b != null && this.c != null)
          ? (this.a + this.b + this.c).toFixed(2)
          : '-';
      },
      get luas() {
        if (this.a == null || this.b == null || this.c == null) return '-';
        const s = (this.a + this.b + this.c) / 2;
        const v = s * (s - this.a) * (s - this.b) * (s - this.c);
        return v > 0 ? Math.sqrt(v).toFixed(2) : '-';
            },
          reset() {
        this.a = null;
        this.b = null;
        this.c = null;
          }
      }
    }
  
</script>

      <!-- Trapesium -->
<div x-data="trapesiumModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Trapesium</div>
  <img src="{{ asset('images/6.svg') }}" alt="Trapesium"
       class="mx-auto mb-4 w-24 h-24 object-contain" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal Overlay -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <!-- Modal Box -->
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-xl mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Trapesium</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Keliling</strong>: <code>K = a + b + c + d</code></li>
        <li><strong>Luas</strong>: <code>L = ((a + b) / 2) &times; t</code></li>
      </ul>

      <!-- Input Sisi & Tinggi -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-6">
        <div>
          <label class="block mb-1 font-medium">Sisi a (atas):</label>
          <input type="number" min="0" step="any" x-model.number="a"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan a">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi b (bawah):</label>
          <input type="number" min="0" step="any" x-model.number="b"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan b">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi c (miring 1):</label>
          <input type="number" min="0" step="any" x-model.number="c"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan c">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi d (miring 2):</label>
          <input type="number" min="0" step="any" x-model.number="d"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan d">
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi (t):</label>
          <input type="number" min="0" step="any" x-model.number="t"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan t">
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Keliling: <span x-text="keliling"></span></div>
        <div>Luas: <span x-text="luas"></span></div>
      </div>

   <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>
 <!-- Trapesium -->
<script>
  function trapesiumModal() {
    return {
      open: false,
      a: null,
      b: null,
      c: null,
      d: null,
      t: null,
      get keliling() {
        if ([this.a, this.b, this.c, this.d].some(v => v == null || v < 0)) return '-';
        return (this.a + this.b + this.c + this.d).toFixed(2);
      },
      get luas() {
        if ([this.a, this.b, this.t].some(v => v == null || v < 0)) return '-';
        return (((this.a + this.b) / 2) * this.t).toFixed(2);
      },
      reset() {
        this.a = null;
        this.b = null;
        this.c = null;
        this.d = null;
        this.t = null;
          }
    }
  }
</script>

<!-- Layang-Layang -->
<div x-data="layangModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Layang-Layang</div>
  <img src="{{ asset('images/7.svg') }}" alt="Layang-Layang"
       class="mx-auto mb-4 w-24 h-24 object-contain" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Layang-Layang</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Keliling</strong>: <code>K = 2 &times; (a + b)</code></li>
        <li><strong>Luas</strong>: <code>L = (d<sub>1</sub> &times; d<sub>2</sub>) / 2</code></li>
      </ul>

      <!-- Input Sisi & Diagonal -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <label class="block mb-1 font-medium">Sisi a:</label>
          <input type="number" min="0" step="any" x-model.number="a"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan a">
        </div>
        <div>
          <label class="block mb-1 font-medium">Sisi b:</label>
          <input type="number" min="0" step="any" x-model.number="b"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan b">
        </div>
        <div>
          <label class="block mb-1 font-medium">Diagonal d₁:</label>
          <input type="number" min="0" step="any" x-model.number="d1"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan d₁">
        </div>
        <div>
          <label class="block mb-1 font-medium">Diagonal d₂:</label>
          <input type="number" min="0" step="any" x-model.number="d2"
                 class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
                 placeholder="Masukkan d₂">
        </div>
      </div>

      <!-- Hasil -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Keliling: <span x-text="keliling"></span></div>
        <div>Luas: <span x-text="luas"></span></div>
      </div>

       <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<script>
  function layangModal() {
    return {
      open: false,
      a: null,
      b: null,
      d1: null,
      d2: null,
      get keliling() {
        return (this.a >= 0 && this.b >= 0)
          ? (2 * (this.a + this.b)).toFixed(2)
          : '-';
      },
      get luas() {
        return (this.d1 >= 0 && this.d2 >= 0)
          ? ((this.d1 * this.d2) / 2).toFixed(2)
          : '-';
      },
      reset() {
        this.a = null;
        this.b = null;
        this.d1 = null;
        this.d2 = null;
          }
    }
  }
</script>

    </div>
  </div>
</section>




<section id="ruang"class="grid-dimensi" aria-label="Bangun Datar 3 Dimensi">

    <div x-data="kubusModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <div class="text-xl font-semibold mb-4 text-center">Kubus</div>
      <img class="floating-img" src="https://storage.googleapis.com/a1aa/image/7fcfafef-0c0e-476a-b49a-904b23adab96.jpg" alt="Kubus" />
  <button @click="open = true"
          class="w-full py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div x-show="open" x-transition.opacity
       class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div @click.away="open = false" x-transition.scale
         class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl">
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Kubus</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = s³</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = 6 × s²</code></li>
      </ul>

      <!-- Input Sisi -->
      <div class="mb-6">
        <label class="block mb-1 font-medium">Sisi (s):</label>
        <input type="number" min="0" step="any" x-model.number="s"
               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
               placeholder="Masukkan panjang sisi">
      </div>

      <!-- Hasil -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

        <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<script>
  function kubusModal() {
    return {
      open: false,
      s: null,
      get volume() {
        return (this.s >= 0)
          ? Math.pow(this.s, 3).toFixed(2)
          : '-';
      },
      get luasPermukaan() {
        return (this.s >= 0)
          ? (6 * Math.pow(this.s, 2)).toFixed(2)
          : '-';
     },
      reset() {
        this.s = null;
          }
      
    }
  }
</script>

    
    <div x-data="balokModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <!-- Judul -->
  <div class="text-xl font-semibold mb-4 text-center">Balok</div>

  <!-- Gambar -->
  <img
    class="floating-img"
    src="https://storage.googleapis.com/a1aa/image/af1f7f55-8678-460a-b2ba-43c6c2d6fd35.jpg"
    alt="Balok"
  />

  <!-- Tombol Buka Modal -->
  <button
    @click="open = true"
    class="w-full mt-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
  >
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <div
      @click.away="open = false"
      x-transition.scale
      class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl"
    >
      <!-- Header Modal -->
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Balok</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = p × l × t</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = 2 × (p × l + p × t + l × t)</code></li>
      </ul>

      <!-- Input -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
          <label class="block mb-1 font-medium">Panjang (p):</label>
          <input type="number" min="0" step="any" x-model.number="p"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 5" />
        </div>
        <div>
          <label class="block mb-1 font-medium">Lebar (l):</label>
          <input type="number" min="0" step="any" x-model.number="l"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 3" />
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi (t):</label>
          <input type="number" min="0" step="any" x-model.number="t"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 4" />
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

      <!-- Tombol Tutup -->
       <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<!-- Script Alpine.js -->
<script>
  function balokModal() {
    return {
      open: false,
      p: null,
      l: null,
      t: null,
      get volume() {
        return this.p >= 0 && this.l >= 0 && this.t >= 0
          ? (this.p * this.l * this.t).toFixed(2)
          : '-';
      },
      get luasPermukaan() {
        return this.p >= 0 && this.l >= 0 && this.t >= 0
          ? (2 * (this.p * this.l + this.p * this.t + this.l * this.t)).toFixed(2)
          : '-';
      },
   
      reset() {
        this.p = null;
        this.l = null;
        this.t = null;
          }
      
    
    };
  }
</script>

<div x-data="tabungModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <!-- Judul -->
  <div class="text-xl font-semibold mb-4 text-center">Tabung</div>

  <!-- Gambar -->
  <img
    class="floating-img"
    src="https://storage.googleapis.com/a1aa/image/1148d18b-8d6c-4b40-3799-5ed00c7d8e77.jpg"
    alt="Tabung"
  />

  <!-- Tombol Buka Modal -->
  <button
    @click="open = true"
    class="w-full mt-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
  >
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <div
      @click.away="open = false"
      x-transition.scale
      class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl"
    >
      <!-- Header Modal -->
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Tabung</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = π × r² × t</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = 2 × π × r × (r + t)</code></li>
      </ul>

      <!-- Input -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
          <label class="block mb-1 font-medium">Jari-jari (r):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="r"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 7"
          />
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi (t):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="t"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 10"
          />
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

      <!-- Tombol Tutup -->
            <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<!-- Script Alpine.js -->
<script>
  function tabungModal() {
    return {
      open: false,
      r: null,
      t: null,
      get volume() {
        return this.r >= 0 && this.t >= 0
          ? (Math.PI * Math.pow(this.r, 2) * this.t).toFixed(2)
          : '-';
      },
      get luasPermukaan() {
        return this.r >= 0 && this.t >= 0
          ? (2 * Math.PI * this.r * (this.r + this.t)).toFixed(2)
          : '-';
      },
      reset() {
        this.r = null;
        this.t = null;
        
          }
    };
  }
</script>


   <div x-data="bolaModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <!-- Judul -->
  <div class="text-xl font-semibold mb-4 text-center">Bola</div>

  <!-- Gambar -->
  <img
    class="floating-img"
    src="https://storage.googleapis.com/a1aa/image/3869dfc9-e2e2-407e-9b21-a441e8066a74.jpg"
    alt="Bola"
  />

  <!-- Tombol Buka Modal -->
  <button
    @click="open = true"
    class="w-full mt-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
  >
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <div
      @click.away="open = false"
      x-transition.scale
      class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl"
    >
      <!-- Header Modal -->
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Bola</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = (4/3) × π × r³</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = 4 × π × r²</code></li>
      </ul>

      <!-- Input -->
      <div class="mb-6">
        <label class="block mb-1 font-medium">Jari-jari (r):</label>
        <input
          type="number"
          min="0"
          step="any"
          x-model.number="r"
          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
          placeholder="Masukkan jari-jari bola"
        />
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

      <!-- Tombol Tutup -->
      <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<!-- Script Alpine.js -->
<script>
  function bolaModal() {
    return {
      open: false,
      r: null,
      get volume() {
        return this.r >= 0
          ? ((4 / 3) * Math.PI * Math.pow(this.r, 3)).toFixed(2)
          : '-';
      },
      get luasPermukaan() {
        return this.r >= 0
          ? (4 * Math.PI * Math.pow(this.r, 2)).toFixed(2)
          : '-';
      },
      reset() {
        this.r = null;
   
        
          }
    };
  }
</script>

<div x-data="kerucutModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <!-- Judul -->
  <div class="text-xl font-semibold mb-4 text-center">Kerucut</div>

  <!-- Gambar -->
  <img
    class="floating-img"
    src="https://storage.googleapis.com/a1aa/image/03e06ec2-4610-4282-e1e2-97607a008c39.jpg"
    alt="Kerucut"
  />

  <!-- Tombol Buka Modal -->
  <button
    @click="open = true"
    class="w-full mt-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
  >
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <div
      @click.away="open = false"
      x-transition.scale
      class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl"
    >
      <!-- Header Modal -->
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Kerucut</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = (1/3) × π × r² × t</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = π × r × (r + s)</code></li>
        <li><em>(s = garis pelukis)</em></li>
      </ul>

      <!-- Input -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
          <label class="block mb-1 font-medium">Jari-jari (r):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="r"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 5"
          />
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi (t):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="t"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 10"
          />
        </div>
        <div>
          <label class="block mb-1 font-medium">Garis Pelukis (s):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="s"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Contoh: 11.18"
          />
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

      <!-- Tombol Tutup -->
      <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<!-- Script Alpine.js -->
<script>
  function kerucutModal() {
    return {
      open: false,
      r: null,
      t: null,
      s: null,
      get volume() {
        return this.r >= 0 && this.t >= 0
          ? ((1 / 3) * Math.PI * Math.pow(this.r, 2) * this.t).toFixed(2)
          : '-';
      },
      get luasPermukaan() {
        return this.r >= 0 && this.s >= 0
          ? (Math.PI * this.r * (this.r + this.s)).toFixed(2)
          : '-';
      },
      reset() {
        this.r = null;
        this.t = null;
        this.s = null;
   
        
          }
    };
  }
</script>

   <div x-data="prismaModal()" class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition">
  <!-- Judul -->
  <div class="text-xl font-semibold mb-4 text-center">Prisma Segitiga</div>

  <!-- Gambar -->
  <img
    class="floating-img"
    src="https://storage.googleapis.com/a1aa/image/cbd8e65f-1380-4a1b-cb64-8ef61e60c9a0.jpg"
    alt="Prisma"
  />

  <!-- Tombol Buka Modal -->
  <button
    @click="open = true"
    class="w-full mt-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
  >
    Lihat Rumus
  </button>

  <!-- Modal -->
  <div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
  >
    <div
      @click.away="open = false"
      x-transition.scale
      class="bg-white rounded-2xl p-8 w-full max-w-lg mx-4 shadow-2xl"
    >
      <!-- Header Modal -->
      <h3 class="text-2xl font-bold mb-6 text-center">Rumus & Hitung Prisma Segitiga</h3>

      <!-- Rumus -->
      <ul class="mb-6 space-y-2 text-lg list-disc list-inside">
        <li><strong>Volume</strong>: <code>V = Luas Alas × t</code></li>
        <li><strong>Luas Permukaan</strong>: <code>L = 2 × Luas Alas + Keliling Alas × t</code></li>
        <li><em>(t = tinggi prisma)</em></li>
      </ul>

      <!-- Input -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
          <label class="block mb-1 font-medium">Alas Segitiga (a):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="a"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Panjang alas"
          />
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi Segitiga (h):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="h"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Tinggi alas segitiga"
          />
        </div>
        <div>
          <label class="block mb-1 font-medium">Tinggi Prisma (t):</label>
          <input
            type="number"
            min="0"
            step="any"
            x-model.number="t"
            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring"
            placeholder="Tinggi prisma"
          />
        </div>
      </div>

      <!-- Output -->
      <div class="mb-6 text-lg text-gray-800 space-y-2">
        <div>Volume: <span x-text="volume"></span></div>
        <div>Luas Permukaan: <span x-text="luasPermukaan"></span></div>
      </div>

      <!-- Tombol Tutup -->
      <div class="d-flex text-center justify-center gap-4 mt-4">
  
                
                  <button @click="open = false"
                          class="px-6 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 transition">
                    Tutup
                  </button>
                  <!-- <div class="text-center mb-4"> -->
                  <button @click="reset"
                  class="px-6 py-2 bg-blue-400 text-white rounded-lg hover:bg-pink-500 transition">
                  Reset
                  </button>


              </div>
    </div>
  </div>
</div>

<!-- Script Alpine.js -->
<script>
  function prismaModal() {
    return {
      open: false,
      a: null, // alas segitiga
      h: null, // tinggi segitiga (alas)
      t: null, // tinggi prisma
      get luasAlas() {
        return this.a >= 0 && this.h >= 0
          ? 0.5 * this.a * this.h
          : null;
      },
      get kelilingAlas() {
        // Anggap segitiga sama sisi, keliling = 3 * a
        return this.a >= 0 ? this.a * 3 : null;
      },
      get volume() {
        return this.luasAlas !== null && this.t >= 0
          ? Math.round(this.luasAlas * this.t)
          : '-';
      },
      get luasPermukaan() {
        return this.luasAlas !== null && this.kelilingAlas !== null && this.t >= 0
          ? Math.round(2 * this.luasAlas + this.kelilingAlas * this.t)
          : '-';
       },
      reset() {
        this.a = null;
        this.h = null;
        this.t = null;
   
        
          }
    };
  }
</script>


  </section>

  
</body>
</html>
