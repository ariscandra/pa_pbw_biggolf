(function () {
  if (typeof Vue === "undefined" || typeof bootstrap === "undefined") {
    return;
  }
  var mount = document.getElementById("app-beranda-ulasan");
  if (!mount) {
    return;
  }
  var ulasanDataset = mount.dataset.ulasanItems || "[]";

  function normalisasiUlasanItems(raw) {
    if (!Array.isArray(raw)) {
      return [];
    }
    return raw
      .map(function (item, idx) {
        if (!item || typeof item !== "object") {
          return null;
        }
        var rating = Number(item.rating || 0);
        if (!Number.isFinite(rating)) {
          rating = 0;
        }
        rating = Math.max(1, Math.min(5, Math.round(rating)));
        var teks = typeof item.teks === "string" ? item.teks.trim() : "";
        if (!teks) {
          return null;
        }
        return {
          id: Number(item.id || idx + 1),
          nama:
            typeof item.nama === "string" && item.nama.trim()
              ? item.nama.trim()
              : "Pengunjung",
          rating: rating,
          tanggal:
            typeof item.tanggal === "string" && item.tanggal.trim()
              ? item.tanggal.trim()
              : "Baru saja",
          terverifikasi: !!item.terverifikasi,
          teks: teks,
        };
      })
      .filter(function (item) {
        return !!item;
      });
  }

  var UlasanDariDb = [];
  try {
    UlasanDariDb = normalisasiUlasanItems(JSON.parse(ulasanDataset));
  } catch (_error) {
    UlasanDariDb = [];
  }

  var template =
    "" +
    '<div class="beranda-ulasan__vue-root">' +
    '  <p class="beranda-ulasan__sr-live" aria-live="polite">{{ liveRingkas }}</p>' +
    '  <p v-if="n === 0" class="beranda-ulasan__kosong text-center text-secondary mb-4">Belum ada ulasan disetujui untuk ditampilkan.</p>' +
    "  <div v-else" +
    '    class="beranda-ulasan__stack"' +
    '    @mouseenter="hoverStack = true"' +
    '    @mouseleave="hoverStack = false"' +
    "  >" +
    '    <article class="beranda-ulasan__kartu beranda-ulasan__kartu--pinggir" :class="{ \'beranda-ulasan__kartu--tukar\': paperTick }" aria-hidden="true">' +
    '      <span v-if="atas.terverifikasi" class="beranda-ulasan__badge">Kunjungan terverifikasi</span>' +
    '      <p class="beranda-ulasan__meta">{{ atas.tanggal }}</p>' +
    '      <h3 class="beranda-ulasan__nama">{{ atas.nama }}</h3>' +
    '      <p class="beranda-ulasan__bintang-tampil" aria-hidden="true">{{ bintangTeks(atas.rating) }}</p>' +
    '      <p class="beranda-ulasan__teks">{{ atas.teks }}</p>' +
    "    </article>" +
    '    <article class="beranda-ulasan__kartu beranda-ulasan__kartu--fokus" :class="{ \'beranda-ulasan__kartu--tukar\': paperTick }">' +
    '      <span v-if="tengah.terverifikasi" class="beranda-ulasan__badge">Kunjungan terverifikasi</span>' +
    '      <p class="beranda-ulasan__meta">{{ tengah.tanggal }}</p>' +
    '      <h3 class="beranda-ulasan__nama">{{ tengah.nama }}</h3>' +
    '      <p class="beranda-ulasan__bintang-tampil">' +
    '        <span class="visually-hidden">Rating {{ tengah.rating }} dari lima.</span>' +
    '        <span aria-hidden="true">{{ bintangTeks(tengah.rating) }}</span>' +
    "      </p>" +
    '      <p class="beranda-ulasan__teks">{{ tengah.teks }}</p>' +
    "    </article>" +
    '    <article class="beranda-ulasan__kartu beranda-ulasan__kartu--pinggir" :class="{ \'beranda-ulasan__kartu--tukar\': paperTick }" aria-hidden="true">' +
    '      <span v-if="bawah.terverifikasi" class="beranda-ulasan__badge">Kunjungan terverifikasi</span>' +
    '      <p class="beranda-ulasan__meta">{{ bawah.tanggal }}</p>' +
    '      <h3 class="beranda-ulasan__nama">{{ bawah.nama }}</h3>' +
    '      <p class="beranda-ulasan__bintang-tampil" aria-hidden="true">{{ bintangTeks(bawah.rating) }}</p>' +
    '      <p class="beranda-ulasan__teks">{{ bawah.teks }}</p>' +
    "    </article>" +
    "  </div>" +
    '  <div class="beranda-ulasan__aksi">' +
    '    <a class="beranda-ulasan__tautan-lihat" href="/ulasan"><i class="bi bi-arrow-up-right-circle" aria-hidden="true"></i><span>Lihat semua</span></a>' +
    '    <button type="button" class="beranda-ulasan__tombol-tulis" data-ulasan-open-modal data-ulasan-modal-target="modalTulisUlasanShared" data-ulasan-redirect="/#beranda-ulasan">' +
    '      <i class="bi bi-pencil-square" aria-hidden="true"></i>' +
    "      Tulis ulasan" +
    "    </button>" +
    "  </div>" +
    "</div>";

  var createApp = Vue.createApp;

  createApp({
    template: template,
    data: function () {
      var mq = window.matchMedia("(prefers-reduced-motion: reduce)");
      return {
        ulasan: UlasanDariDb,
        fokus: 0,
        reduceMotion: mq.matches,
        hoverStack: false,
        paperTick: false,
        _paperT: null,
        timerId: null,
        _mq: mq,
      };
    },
    computed: {
      n: function () {
        return this.ulasan.length;
      },
      atas: function () {
        return this.ulasan[(this.fokus + this.n - 1) % this.n];
      },
      tengah: function () {
        return this.ulasan[this.fokus];
      },
      bawah: function () {
        return this.ulasan[(this.fokus + 1) % this.n];
      },
      liveRingkas: function () {
        if (this.n === 0) {
          return "Belum ada ulasan disetujui yang ditampilkan.";
        }
        return (
          "Ulasan terpilih: " +
          this.tengah.nama +
          ", " +
          this.tengah.rating +
          " bintang."
        );
      },
    },
    watch: {
      hoverStack: function () {
        this.jadwalRotasi();
      },
      reduceMotion: function () {
        this.jadwalRotasi();
      },
      fokus: function (_newVal, oldVal) {
        if (this.reduceMotion) {
          return;
        }
        if (oldVal === undefined) {
          return;
        }
        this.paperTick = true;
        var self = this;
        if (this._paperT !== null) {
          clearTimeout(this._paperT);
        }
        this._paperT = window.setTimeout(function () {
          self.paperTick = false;
          self._paperT = null;
        }, 760);
      },
    },
    mounted: function () {
      var self = this;
      this._onMq = function (e) {
        self.reduceMotion = e.matches;
      };
      this._mq.addEventListener("change", this._onMq);
      this.$nextTick(function () {
        self.jadwalRotasi();
      });
    },
    beforeUnmount: function () {
      this.clearTimer();
      if (this._paperT !== null) {
        clearTimeout(this._paperT);
        this._paperT = null;
      }
      if (this._mq && this._onMq) {
        this._mq.removeEventListener("change", this._onMq);
      }
    },
    methods: {
      clearTimer: function () {
        if (this.timerId !== null) {
          clearInterval(this.timerId);
          this.timerId = null;
        }
      },
      jadwalRotasi: function () {
        this.clearTimer();
        if (this.reduceMotion || this.hoverStack || this.n < 2) {
          return;
        }
        this.timerId = window.setInterval(
          function () {
            this.fokus = (this.fokus + 1) % this.n;
          }.bind(this),
          4500,
        );
      },
      bintangTeks: function (r) {
        var filled = "★".repeat(Math.min(5, Math.max(0, r)));
        var empty = "☆".repeat(Math.max(0, 5 - r));
        return filled + empty;
      },
    },
  }).mount(mount);
})();
