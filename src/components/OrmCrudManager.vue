<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Database,
  Plus,
  Search,
  CheckCircle2,
  Trash2,
  RefreshCw,
  Code2,
  Check,
  FolderGit2,
  ShoppingBag,
  Pencil,
  Calculator,
  AlertCircle,
  ImagePlus,
  X,
  Globe,
  ShieldCheck,
  Play,
  Sparkles
} from 'lucide-vue-next'
import {
  API_BASE_URL,
  getToken,
  resolveStorageUrl,
  getOriginComparison,
  healthApi,
  meApi,
  testProtectedWithoutTokenApi,
  getKategorisApi,
  getTitipansApi,
  createTitipanApi,
  updateTitipanApi,
  deleteTitipanApi
} from '@/services/api'

const props = defineProps({
  currentTheme: {
    type: Object,
    default: () => ({
      primary: '#f97316',
      primaryHover: '#ea580c',
      lightBg: '#fff7ed',
      border: '#fed7aa',
      shadow: 'rgba(249, 115, 22, 0.25)'
    })
  }
})

const emit = defineEmits(['add-to-room'])

// --- STATE MANAGEMENT ---
const activeTab = ref('crud') // 'crud' | 'schema' | 'checklist'
const backendStatus = ref('checking') // 'checking' | 'connected' | 'offline'
const isLoading = ref(false)
const isSubmitting = ref(false)
const searchQuery = ref('')
const selectedKategori = ref('all')
const statusFilter = ref('all')
const showAddModal = ref(false)
const showEditModal = ref(false)
const showSplitModal = ref(false)
const previewImageModal = ref(null) // { src, title, path }
const notification = ref(null)
const formErrors = ref({})
const formErrorMessage = ref('')
const addImageFile = ref(null)
const addImagePreview = ref('')
const editImageFile = ref(null)
const editImagePreview = ref('')
const addFileInputRef = ref(null)
const editFileInputRef = ref(null)

// Auto-split ongkir & diskon state
const splitTotalOngkir = ref(15000)
const splitTotalDiskon = ref(10000)

// Kategori default NitipDong (fallback jika server offline)
const kategoris = ref([
  { id: 1, nama_kategori: 'Makanan Berat', deskripsi: 'Nasi ayam geprek, nasi padang, mie ayam, soto, dan menu mengenyangkan.' },
  { id: 2, nama_kategori: 'Minuman & Kopi', deskripsi: 'Es kopi susu gula aren, matcha latte, es teh jumbo, dan jus segar.' },
  { id: 3, nama_kategori: 'Cemilan / Dessert', deskripsi: 'Croissant, dimsum, risoles mayo, pisang cokelat, dan jajanan sore.' },
  { id: 4, nama_kategori: 'Fast Food', deskripsi: 'Burger, fried chicken, kentang goreng, dan paket hemat cepat saji.' }
])

const defaultTitipans = [
  {
    id: 1,
    kategori_id: 1,
    nama_pemesan: 'Syauqi Faradiz',
    nama_menu: 'Ayam Geprek Sambal Korek Level 3 + Nasi',
    jumlah: 1,
    harga_satuan: 18000,
    ongkir_proporsional: 2500,
    diskon_proporsional: 2000,
    status_bayar: 'Lunas',
    catatan: 'Sambal dipisah, minta timun agak banyak.',
    created_at: '2026-12-09 12:00:00'
  },
  {
    id: 2,
    kategori_id: 2,
    nama_pemesan: 'Lalu Fathan',
    nama_menu: 'Es Kopi Susu Gula Aren Double Shot',
    jumlah: 2,
    harga_satuan: 18000,
    ongkir_proporsional: 2500,
    diskon_proporsional: 3000,
    status_bayar: 'Belum Lunas',
    catatan: 'Less sugar 50%, less ice.',
    created_at: '2026-12-09 12:05:00'
  },
  {
    id: 3,
    kategori_id: 1,
    nama_pemesan: 'Putu Oka',
    nama_menu: 'Nasi Padang Rendang Daging + Perkedel',
    jumlah: 1,
    harga_satuan: 26000,
    ongkir_proporsional: 2500,
    diskon_proporsional: 0,
    status_bayar: 'Lunas',
    catatan: 'Kuah gulai dan daun singkong dipisah.',
    created_at: '2026-12-09 12:10:00'
  }
]

const titipans = ref([])

const newForm = ref({
  nama_pemesan: '',
  kategori_id: 1,
  nama_menu: '',
  jumlah: 1,
  harga_satuan: 18000,
  ongkir_proporsional: 2500,
  diskon_proporsional: 0,
  status_bayar: 'Belum Lunas',
  catatan: ''
})

const editForm = ref({
  id: null,
  nama_pemesan: '',
  kategori_id: 1,
  nama_menu: '',
  jumlah: 1,
  harga_satuan: 0,
  ongkir_proporsional: 0,
  diskon_proporsional: 0,
  status_bayar: 'Belum Lunas',
  catatan: '',
  image: null,
  image_url: null,
  image_data_url: null
})

const getImageSrc = (item) => {
  if (!item) return null
  if (item.image_data_url) return item.image_data_url
  return resolveStorageUrl(item.image, item.image_url)
}

// --- STATE UJI INTEGRASI API & CORS (Pertemuan 13 / Sprint 11) ---
const testTargetOrigin = ref(API_BASE_URL || 'http://127.0.0.1:8000')
const isTestingApi = ref(false)
const testResult = ref(null) // { ok, label, statusText, url, json, note }

const activeOriginInfo = computed(() => getOriginComparison(API_BASE_URL))
const testerOriginInfo = computed(() => getOriginComparison(testTargetOrigin.value))

const runIntegrationTest = async (scenario) => {
  isTestingApi.value = true
  testResult.value = null
  try {
    if (scenario === 'get_titipans') {
      const { response, data, url } = await getTitipansApi()
      testResult.value = {
        ok: response.ok,
        label: 'GET /api/titipans (Bearer JWT)',
        statusText: `${response.status} ${response.statusText || (response.ok ? 'OK' : 'ERROR')}`,
        url,
        json: JSON.stringify(data, null, 2),
        note: response.ok
          ? `Berhasil mengambil ${Array.isArray(data?.data) ? data.data.length : 0} data titipan dari Laravel API.`
          : 'Gagal mengambil data. Pastikan sudah login JWT dan server Laravel berjalan.'
      }
    } else if (scenario === 'cors_health') {
      const target = testTargetOrigin.value.trim().replace(/\/+$/, '')
      const { response, data, url } = await healthApi(target)
      testResult.value = {
        ok: response.ok,
        label: 'CORS Check · GET /api/health',
        statusText: `${response.status} ${response.statusText || (response.ok ? 'OK' : 'ERROR')}`,
        url,
        json: JSON.stringify(data, null, 2),
        note: testerOriginInfo.value.isCrossOrigin
          ? `Cross-Origin (${testerOriginInfo.value.frontendOrigin} → ${testerOriginInfo.value.targetOrigin}) DIIZINKAN oleh response header CORS Laravel!`
          : 'Request berhasil (same-origin / Vite proxy).'
      }
    } else if (scenario === 'jwt_me') {
      const { response, data, url } = await meApi()
      testResult.value = {
        ok: response.ok,
        label: 'JWT Protected · GET /api/me',
        statusText: `${response.status} ${response.statusText || (response.ok ? 'OK' : 'ERROR')}`,
        url,
        json: JSON.stringify(data, null, 2),
        note: response.ok
          ? 'Token JWT valid dikirim melalui header Authorization: Bearer <token>.'
          : 'Token tidak tersedia atau invalid. Silakan login terlebih dahulu.'
      }
    } else if (scenario === 'jwt_unauth') {
      const { response, data, url } = await testProtectedWithoutTokenApi(API_BASE_URL)
      testResult.value = {
        ok: response.status === 401,
        label: 'JWT Guard · GET /api/titipans (Tanpa Token)',
        statusText: `${response.status} ${response.statusText || (response.status === 401 ? 'Unauthorized' : '')}`,
        url,
        json: JSON.stringify(data, null, 2),
        note: response.status === 401
          ? 'Sesuai ekspektasi! Middleware auth:api menolak akses tanpa token (401 Unauthorized). Sesi login kamu tetap aman.'
          : 'Respons tidak sesuai ekspektasi 401.'
      }
    }
  } catch (err) {
    testResult.value = {
      ok: false,
      label: `Gagal · ${scenario}`,
      statusText: 'NETWORK / CORS ERROR',
      url: scenario === 'cors_health' ? `${testTargetOrigin.value}/api/health` : '/api/...',
      json: err?.message || String(err),
      note: 'Periksa apakah server Laravel berjalan (php artisan serve) dan origin frontend ada di allowed_origins pada backend/config/cors.php.'
    }
  } finally {
    isTestingApi.value = false
  }
}

// --- CHECKLIST INTERAKTIF PERTEMUAN 13 (13 Kriteria) ---
const CHECKLIST_KEY = 'nitipdong_week13_checklist'
const defaultChecklistItems = [
  { id: 1, text: 'CORS dipahami dan dikonfigurasi di backend/config/cors.php.', done: true },
  { id: 2, text: 'Origin frontend (localhost:5173 / localhost:3000) dikenali.', done: true },
  { id: 3, text: 'Frontend dapat mengakses Laravel API tanpa CORS error.', done: false },
  { id: 4, text: 'GET API (/api/titipans & /api/kategoris) berhasil.', done: false },
  { id: 5, text: 'POST API (tambah titipan + FormData foto) berhasil.', done: false },
  { id: 6, text: 'UPDATE API (edit / ganti foto / toggle Lunas) berhasil.', done: false },
  { id: 7, text: 'DELETE API (hapus record + file gambar) berhasil.', done: false },
  { id: 8, text: 'JSON response diproses dengan response.json().', done: true },
  { id: 9, text: 'Data titipan & foto tampil dinamis di frontend Vue.', done: false },
  { id: 10, text: 'Login API (/api/login) menghasilkan JWT token.', done: false },
  { id: 11, text: 'Header Authorization: Bearer <token> dikirim otomatis.', done: true },
  { id: 12, text: 'Protected API (/api/me & /api/titipans) terproteksi 401.', done: false },
  { id: 13, text: 'Commit dan Push perubahan ke repository selesai.', done: false }
]

const checklistItems = ref(defaultChecklistItems.map((i) => ({ ...i })))

const loadChecklist = () => {
  try {
    const saved = localStorage.getItem(CHECKLIST_KEY)
    if (saved) {
      const parsed = JSON.parse(saved)
      if (Array.isArray(parsed) && parsed.length === defaultChecklistItems.length) {
        checklistItems.value = parsed
      }
    }
  } catch {}
}

const toggleChecklistItem = (id) => {
  const item = checklistItems.value.find((c) => c.id === id)
  if (item) {
    item.done = !item.done
    try {
      localStorage.setItem(CHECKLIST_KEY, JSON.stringify(checklistItems.value))
    } catch {}
  }
}

const checklistDoneCount = computed(() => checklistItems.value.filter((i) => i.done).length)

// --- SEO AUDIT & URL SLUG HELPER (Pertemuan 14 / Sprint 12) ---
const SEO_AUDIT_KEY = 'nitipdong_week14_seo_audit'
const slugInput = ref('Ayam Geprek Sambal Korek + Es Teh')
const generatedSlug = computed(() => {
  const slug = slugInput.value
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '')
  return `/titipan/${slug || 'menu-nitipdong'}`
})

const defaultSeoAuditItems = [
  { id: 1, text: 'Title unik dan relevan di setiap halaman (index.html, Vue, Blade).', done: true },
  { id: 2, text: 'Meta description & Open Graph sesuai konten NitipDong.', done: true },
  { id: 3, text: 'Hierarki heading (H1 → H2 → H3) terstruktur.', done: true },
  { id: 4, text: 'Semantic HTML (<header>, <nav>, <main>, <section>, <article>, <footer>).', done: true },
  { id: 5, text: 'URL & slug deskriptif (accessor slug pada model Titipan).', done: true },
  { id: 6, text: 'Alt text deskriptif & loading="lazy" pada gambar konten.', done: true },
  { id: 7, text: 'Sitemap.xml (static & dinamis Laravel) serta robots.txt tersedia.', done: true },
  { id: 8, text: 'Canonical URL & meta robots terpasang.', done: true },
  { id: 9, text: 'Aset hero-fs.jpg dioptimalkan (2,95 MB → 427 KB / -85%).', done: true },
  { id: 10, text: 'Performa (LCP, INP, CLS) & build produksi siap diuji.', done: false }
]

const seoAuditItems = ref(defaultSeoAuditItems.map((i) => ({ ...i })))

const loadSeoAudit = () => {
  try {
    const saved = localStorage.getItem(SEO_AUDIT_KEY)
    if (saved) {
      const parsed = JSON.parse(saved)
      if (Array.isArray(parsed) && parsed.length === defaultSeoAuditItems.length) {
        seoAuditItems.value = parsed
      }
    }
  } catch {}
}

const toggleSeoAuditItem = (id) => {
  const item = seoAuditItems.value.find((c) => c.id === id)
  if (item) {
    item.done = !item.done
    try {
      localStorage.setItem(SEO_AUDIT_KEY, JSON.stringify(seoAuditItems.value))
    } catch {}
  }
}

const seoAuditScore = computed(() => {
  const done = seoAuditItems.value.filter((i) => i.done).length
  return Math.round((done / seoAuditItems.value.length) * 100)
})
const seoAuditDoneCount = computed(() => seoAuditItems.value.filter((i) => i.done).length)

const openImagePreview = (item) => {
  const src = getImageSrc(item)
  if (!src) return
  previewImageModal.value = {
    src,
    title: item.nama_menu,
    path: item.image || 'mode-lokal (data URL)'
  }
}

const validateImageClient = (file, required = true) => {
  if (!file) {
    return required ? 'Foto menu / bukti titipan wajib diunggah.' : null
  }
  if (!file.type || !file.type.startsWith('image/')) {
    return 'File yang diunggah harus berupa gambar.'
  }
  if (file.size > 2048 * 1024) {
    return 'Ukuran gambar maksimal 2048 KB (2 MB).'
  }
  return null
}

const handleAddImageChange = (event) => {
  const file = event.target.files?.[0] || null
  addImageFile.value = file
  if (formErrors.value.image) {
    const next = { ...formErrors.value }
    delete next.image
    formErrors.value = next
  }
  if (!file) {
    addImagePreview.value = ''
    return
  }
  const err = validateImageClient(file, false)
  if (err) {
    addImagePreview.value = ''
    formErrors.value = { ...formErrors.value, image: [err] }
    return
  }
  const reader = new FileReader()
  reader.onload = (e) => {
    addImagePreview.value = e.target.result
  }
  reader.readAsDataURL(file)
}

const handleEditImageChange = (event) => {
  const file = event.target.files?.[0] || null
  editImageFile.value = file
  if (formErrors.value.image) {
    const next = { ...formErrors.value }
    delete next.image
    formErrors.value = next
  }
  if (!file) {
    editImagePreview.value = ''
    return
  }
  const err = validateImageClient(file, false)
  if (err) {
    editImagePreview.value = ''
    formErrors.value = { ...formErrors.value, image: [err] }
    return
  }
  const reader = new FileReader()
  reader.onload = (e) => {
    editImagePreview.value = e.target.result
  }
  reader.readAsDataURL(file)
}

const resetAddImage = () => {
  addImageFile.value = null
  addImagePreview.value = ''
  if (addFileInputRef.value) addFileInputRef.value.value = ''
}

const resetEditImage = () => {
  editImageFile.value = null
  editImagePreview.value = ''
  if (editFileInputRef.value) editFileInputRef.value.value = ''
}

const hitungTotalTagihan = (item) => {
  const harga = Number(item.harga_satuan) || 0
  const qty = Number(item.jumlah) || 1
  const ongkir = Number(item.ongkir_proporsional) || 0
  const diskon = Number(item.diskon_proporsional) || 0
  return Math.max(0, (harga * qty) + ongkir - diskon)
}

const formatRupiah = (val) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(val || 0)
}

const showToast = (text, type = 'success') => {
  notification.value = { text, type }
  setTimeout(() => {
    notification.value = null
  }, 4000)
}

const getKategori = (id) => {
  return kategoris.value.find((k) => k.id === Number(id)) || {
    nama_kategori: 'Umum'
  }
}

const clearErrors = () => {
  formErrors.value = {}
  formErrorMessage.value = ''
}

// Cek koneksi & load data melalui Vite proxy + Bearer JWT Token
const loadFromApi = async () => {
  backendStatus.value = 'checking'
  isLoading.value = true
  try {
    if (!getToken()) {
      throw new Error('Belum login JWT')
    }
    const [{ response: resKat, data: jsonKat }, { response: resTitipan, data: jsonTitipan }] = await Promise.all([
      getKategorisApi(),
      getTitipansApi()
    ])

    if (!resKat.ok || !resTitipan.ok) {
      throw new Error('Server Laravel belum merespons')
    }

    if (Array.isArray(jsonKat?.data)) {
      kategoris.value = jsonKat.data
    }
    if (Array.isArray(jsonTitipan?.data)) {
      titipans.value = jsonTitipan.data
    }
    backendStatus.value = 'connected'
  } catch {
    backendStatus.value = 'offline'
    loadFromLocalStorage()
  } finally {
    isLoading.value = false
  }
}

// CREATE: POST /api/titipans (tangani 201 Created & 422 Validation Error)
const handleCreateTitipan = async () => {
  clearErrors()
  isSubmitting.value = true

  const payload = {
    kategori_id: Number(newForm.value.kategori_id),
    nama_pemesan: newForm.value.nama_pemesan.trim(),
    nama_menu: newForm.value.nama_menu.trim(),
    jumlah: Number(newForm.value.jumlah),
    harga_satuan: Number(newForm.value.harga_satuan),
    ongkir_proporsional: Number(newForm.value.ongkir_proporsional) || 0,
    diskon_proporsional: Number(newForm.value.diskon_proporsional) || 0,
    status_bayar: newForm.value.status_bayar,
    catatan: newForm.value.catatan.trim()
  }

  if (backendStatus.value === 'connected') {
    try {
      const formData = new FormData()
      Object.entries(payload).forEach(([key, value]) => {
        formData.append(key, value ?? '')
      })
      if (addImageFile.value) {
        formData.append('image', addImageFile.value)
      }

      const { response: res, data: json } = await createTitipanApi(formData)

      if (res.status === 422) {
        formErrors.value = json?.errors || {}
        formErrorMessage.value = json?.message || 'Validasi gagal, periksa input Anda.'
        isSubmitting.value = false
        return
      }

      if (!res.ok) {
        throw new Error(json?.message || 'Gagal menyimpan data')
      }

      titipans.value.unshift(json.data)
      showToast(json.message || 'Titipan baru berhasil ditambahkan ke database! 🍱')
    } catch (err) {
      showToast(err.message || 'Gagal terhubung ke API Laravel.', 'error')
      isSubmitting.value = false
      return
    }
  } else {
    const errors = {}
    if (!payload.nama_pemesan) errors.nama_pemesan = ['Nama pemesan wajib diisi.']
    if (!payload.nama_menu) errors.nama_menu = ['Nama menu wajib diisi.']
    const imgErr = validateImageClient(addImageFile.value, true)
    if (imgErr) errors.image = [imgErr]

    if (Object.keys(errors).length > 0) {
      formErrors.value = errors
      formErrorMessage.value = 'Validasi gagal, periksa kembali input Anda.'
      isSubmitting.value = false
      return
    }

    const fakePath = `titipans/${Date.now()}-${addImageFile.value.name.replace(/\s+/g, '-')}`
    titipans.value.unshift({
      ...payload,
      id: Date.now(),
      image: fakePath,
      image_data_url: addImagePreview.value,
      created_at: new Date().toISOString()
    })
    saveToLocalStorage()
    showToast('Tersimpan di mode lokal (Server Laravel offline) 🍱')
  }

  newForm.value = {
    nama_pemesan: '',
    kategori_id: kategoris.value[0]?.id || 1,
    nama_menu: '',
    jumlah: 1,
    harga_satuan: 18000,
    ongkir_proporsional: 2500,
    diskon_proporsional: 0,
    status_bayar: 'Belum Lunas',
    catatan: ''
  }
  resetAddImage()
  showAddModal.value = false
  isSubmitting.value = false
}

const openAddModal = () => {
  clearErrors()
  resetAddImage()
  showAddModal.value = true
}

const openEditModal = (item) => {
  clearErrors()
  resetEditImage()
  editForm.value = {
    id: item.id,
    kategori_id: Number(item.kategori_id),
    nama_pemesan: item.nama_pemesan,
    nama_menu: item.nama_menu,
    jumlah: Number(item.jumlah),
    harga_satuan: Number(item.harga_satuan),
    ongkir_proporsional: Number(item.ongkir_proporsional) || 0,
    diskon_proporsional: Number(item.diskon_proporsional) || 0,
    status_bayar: item.status_bayar,
    catatan: item.catatan || '',
    image: item.image || null,
    image_url: item.image_url || null,
    image_data_url: item.image_data_url || null
  }
  showEditModal.value = true
}

// UPDATE: PUT /api/titipans/{id} (atau POST + _method=PUT jika upload file baru)
const handleUpdateTitipan = async () => {
  clearErrors()
  isSubmitting.value = true
  const idx = titipans.value.findIndex((t) => t.id === editForm.value.id)
  if (idx === -1) {
    isSubmitting.value = false
    return
  }

  const payload = {
    kategori_id: Number(editForm.value.kategori_id),
    nama_pemesan: editForm.value.nama_pemesan.trim(),
    nama_menu: editForm.value.nama_menu.trim(),
    jumlah: Number(editForm.value.jumlah),
    harga_satuan: Number(editForm.value.harga_satuan),
    ongkir_proporsional: Number(editForm.value.ongkir_proporsional) || 0,
    diskon_proporsional: Number(editForm.value.diskon_proporsional) || 0,
    status_bayar: editForm.value.status_bayar,
    catatan: editForm.value.catatan.trim()
  }

  if (backendStatus.value === 'connected') {
    try {
      let bodyToSend = payload
      if (editImageFile.value) {
        const formData = new FormData()
        Object.entries(payload).forEach(([key, value]) => {
          formData.append(key, value ?? '')
        })
        formData.append('image', editImageFile.value)
        bodyToSend = formData
      }

      const { response: res, data: json } = await updateTitipanApi(editForm.value.id, bodyToSend)

      if (res.status === 422) {
        formErrors.value = json?.errors || {}
        formErrorMessage.value = json?.message || 'Validasi gagal, periksa input Anda.'
        isSubmitting.value = false
        return
      }

      if (!res.ok) {
        throw new Error(json?.message || 'Gagal memperbarui data')
      }

      titipans.value[idx] = json.data
      showToast(json.message || 'Data titipan berhasil diperbarui!')
    } catch (err) {
      showToast(err.message || 'Gagal terhubung ke API Laravel.', 'error')
      isSubmitting.value = false
      return
    }
  } else {
    const imgErr = validateImageClient(editImageFile.value, false)
    if (imgErr) {
      formErrors.value = { image: [imgErr] }
      formErrorMessage.value = 'Validasi gagal, periksa kembali file gambar Anda.'
      isSubmitting.value = false
      return
    }

    const updated = { ...titipans.value[idx], ...payload }
    if (editImageFile.value && editImagePreview.value) {
      updated.image = `titipans/${Date.now()}-${editImageFile.value.name.replace(/\s+/g, '-')}`
      updated.image_data_url = editImagePreview.value
    }
    titipans.value[idx] = updated
    saveToLocalStorage()
    showToast(`Data titipan ${payload.nama_pemesan} diperbarui (Mode Lokal)!`)
  }

  resetEditImage()
  showEditModal.value = false
  isSubmitting.value = false
}

// 1-Click Toggle Status Pembayaran ('Belum Lunas' <-> 'Lunas') via PUT /api/titipans/{id}
const handleToggleStatus = async (item) => {
  const statusBaru = item.status_bayar === 'Lunas' ? 'Belum Lunas' : 'Lunas'
  const payload = {
    kategori_id: Number(item.kategori_id),
    nama_pemesan: item.nama_pemesan,
    nama_menu: item.nama_menu,
    jumlah: Number(item.jumlah),
    harga_satuan: Number(item.harga_satuan),
    ongkir_proporsional: Number(item.ongkir_proporsional) || 0,
    diskon_proporsional: Number(item.diskon_proporsional) || 0,
    status_bayar: statusBaru,
    catatan: item.catatan || ''
  }

  if (backendStatus.value === 'connected') {
    try {
      const { response: res, data: json } = await updateTitipanApi(item.id, payload)
      if (res.ok) {
        const idx = titipans.value.findIndex((t) => t.id === item.id)
        if (idx !== -1) titipans.value[idx] = json.data
        showToast(`Status ${item.nama_pemesan} diubah menjadi ${statusBaru}!`)
      }
    } catch {
      showToast('Gagal mengubah status ke server Laravel.', 'error')
    }
  } else {
    item.status_bayar = statusBaru
    saveToLocalStorage()
    showToast(`Status ${item.nama_pemesan} diubah menjadi ${statusBaru}!`)
  }
}

// Auto-Split Ongkir & Diskon secara adil lalu sinkron ke API Laravel
const handleApplyAutoSplit = async () => {
  if (titipans.value.length === 0) return

  const count = titipans.value.length
  const ongkirPerOrang = Math.round((Number(splitTotalOngkir.value) || 0) / count)
  const diskonPerOrang = Math.round((Number(splitTotalDiskon.value) || 0) / count)

  isSubmitting.value = true
  try {
    if (backendStatus.value === 'connected') {
      await Promise.all(
        titipans.value.map((item) =>
          updateTitipanApi(item.id, {
            kategori_id: Number(item.kategori_id),
            nama_pemesan: item.nama_pemesan,
            nama_menu: item.nama_menu,
            jumlah: Number(item.jumlah),
            harga_satuan: Number(item.harga_satuan),
            ongkir_proporsional: ongkirPerOrang,
            diskon_proporsional: diskonPerOrang,
            status_bayar: item.status_bayar,
            catatan: item.catatan || ''
          })
        )
      )
      await loadFromApi()
    } else {
      titipans.value = titipans.value.map((item) => ({
        ...item,
        ongkir_proporsional: ongkirPerOrang,
        diskon_proporsional: diskonPerOrang
      }))
      saveToLocalStorage()
    }
    showSplitModal.value = false
    showToast(`Auto-split berhasil! Ongkir ${formatRupiah(ongkirPerOrang)} & Diskon ${formatRupiah(diskonPerOrang)} per pesanan.`)
  } catch {
    showToast('Terjadi kesalahan saat menyinkronkan auto-split.', 'error')
  } finally {
    isSubmitting.value = false
  }
}

// DELETE: DELETE /api/titipans/{id}
const handleDelete = async (id, nama) => {
  if (!confirm(`Yakin ingin menghapus pesanan titipan atas nama "${nama}"?`)) return

  if (backendStatus.value === 'connected') {
    try {
      const { response: res } = await deleteTitipanApi(id)
      if (!res.ok) throw new Error('Gagal menghapus di server')
      titipans.value = titipans.value.filter((t) => t.id !== id)
      showToast(`Pesanan ${nama} berhasil dihapus dari database.`)
    } catch {
      showToast('Gagal menghapus data dari server Laravel.', 'error')
    }
  } else {
    titipans.value = titipans.value.filter((t) => t.id !== id)
    saveToLocalStorage()
    showToast(`Pesanan ${nama} berhasil dihapus (Mode Lokal).`)
  }
}

const handleAddToCurrentRoom = (item) => {
  emit('add-to-room', {
    personName: item.nama_pemesan,
    name: item.nama_menu,
    resto: getKategori(item.kategori_id).nama_kategori,
    notes: item.catatan || '',
    price: item.harga_satuan,
    qty: item.jumlah
  })
  showToast(`"${item.nama_menu}" (${item.nama_pemesan}) dimasukkan ke Room Aktif! 🎉`)
}

const saveToLocalStorage = () => {
  try {
    localStorage.setItem('nitipdong_week10_titipans', JSON.stringify(titipans.value))
  } catch {}
}

const loadFromLocalStorage = () => {
  try {
    const saved = localStorage.getItem('nitipdong_week10_titipans')
    if (saved) {
      titipans.value = JSON.parse(saved)
      return
    }
  } catch {}
  titipans.value = [...defaultTitipans]
}

const filteredTitipans = computed(() => {
  return titipans.value.filter((item) => {
    if (selectedKategori.value !== 'all' && Number(item.kategori_id) !== Number(selectedKategori.value)) {
      return false
    }
    if (statusFilter.value !== 'all' && item.status_bayar !== statusFilter.value) {
      return false
    }
    if (searchQuery.value.trim()) {
      const q = searchQuery.value.toLowerCase().trim()
      return (
        item.nama_pemesan?.toLowerCase().includes(q) ||
        item.nama_menu?.toLowerCase().includes(q) ||
        item.catatan?.toLowerCase().includes(q)
      )
    }
    return true
  })
})

const stats = computed(() => {
  const totalPesanan = titipans.value.length
  const totalTagihanKeseluruhan = titipans.value.reduce((sum, item) => sum + hitungTotalTagihan(item), 0)
  const sudahLunas = titipans.value
    .filter((item) => item.status_bayar === 'Lunas')
    .reduce((sum, item) => sum + hitungTotalTagihan(item), 0)
  const belumLunas = titipans.value
    .filter((item) => item.status_bayar === 'Belum Lunas')
    .reduce((sum, item) => sum + hitungTotalTagihan(item), 0)

  return {
    totalPesanan,
    totalTagihanKeseluruhan,
    sudahLunas,
    belumLunas
  }
})

onMounted(() => {
  loadChecklist()
  loadSeoAudit()
  loadFromApi()
})
</script>

<template>
  <div class="space-y-6">
    <!-- Header Komponen -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 shadow-sm">
      <div class="flex items-center gap-4">
        <div
          class="w-12 h-12 rounded-2xl flex items-center justify-center text-white shadow-lg shrink-0"
          :style="{ backgroundColor: currentTheme.primary, boxShadow: `0 10px 25px -5px ${currentTheme.shadow}` }"
        >
          <Database class="w-6 h-6" />
        </div>
        <div>
          <div class="flex items-center gap-2 flex-wrap">
            <h2 class="text-xl font-black text-slate-900 dark:text-white">
              Database &amp; RESTful API Titipan
            </h2>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-orange-100 text-orange-700 dark:bg-orange-950 dark:text-orange-300 border border-orange-200 dark:border-orange-800">
              Week 13 • CORS &amp; API Integration
            </span>
          </div>
          <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
            Mode aktif: <strong class="text-slate-700 dark:text-zinc-200">{{ activeOriginInfo.mode }}</strong> • Terhubung ke <code class="text-xs font-mono font-bold text-orange-600 dark:text-orange-400">/api/titipans</code> &amp; <code class="text-xs font-mono font-bold text-orange-600 dark:text-orange-400">/api/kategoris</code> (JWT + FormData).
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2 flex-wrap">
        <div
          class="flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-extrabold border transition"
          :class="backendStatus === 'connected'
            ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800'
            : backendStatus === 'checking'
            ? 'bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 border-slate-200 dark:border-zinc-700'
            : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800'"
        >
          <span
            class="w-2 h-2 rounded-full"
            :class="backendStatus === 'connected' ? 'bg-emerald-500 animate-pulse' : backendStatus === 'checking' ? 'bg-slate-400' : 'bg-amber-500'"
          />
          <span v-if="backendStatus === 'connected'">Laravel REST API Live</span>
          <span v-else-if="backendStatus === 'checking'">Menghubungkan API...</span>
          <span v-else>Server Laravel Offline (Fallback Lokal)</span>
        </div>

        <button
          @click="loadFromApi"
          class="p-2 rounded-xl text-slate-500 hover:text-slate-800 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-slate-100 dark:hover:bg-zinc-800 transition cursor-pointer"
          title="Muat ulang data dari REST API Laravel"
        >
          <RefreshCw class="w-4 h-4" :class="{ 'animate-spin': isLoading }" />
        </button>

        <button
          @click="showSplitModal = true"
          class="px-3.5 py-2 rounded-xl border border-slate-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 font-bold text-xs transition flex items-center gap-1.5 cursor-pointer hover:bg-slate-50"
        >
          <Calculator class="w-3.5 h-3.5" />
          <span>Auto-Split</span>
        </button>

        <button
          @click="openAddModal"
          class="px-4 py-2 rounded-xl text-white font-extrabold text-xs shadow-md transition flex items-center gap-2 cursor-pointer"
          :style="{ backgroundColor: currentTheme.primary, boxShadow: `0 8px 20px -4px ${currentTheme.shadow}` }"
        >
          <Plus class="w-4 h-4" />
          <span>Tambah Titipan</span>
        </button>
      </div>
    </div>

    <!-- Banner info jika server Laravel belum dinyalakan -->
    <div
      v-if="backendStatus === 'offline'"
      class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 text-xs flex items-start gap-3"
    >
      <AlertCircle class="w-4 h-4 shrink-0 mt-0.5" />
      <div>
        <span class="font-bold">Backend Laravel (`backend/`) belum aktif di port 8000.</span>
        Jalankan <code class="font-mono bg-amber-100 dark:bg-amber-900/60 px-1.5 py-0.5 rounded">cd backend && php artisan serve</code> agar semua perubahan tersimpan permanen ke database SQLite/MySQL Laravel.
      </div>
    </div>

    <!-- Toast Notification -->
    <div
      v-if="notification"
      class="p-3.5 rounded-2xl text-xs font-bold flex items-center justify-between shadow-sm transition"
      :class="notification.type === 'success'
        ? 'bg-emerald-50 text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
        : 'bg-rose-50 text-rose-800 dark:bg-rose-950/50 dark:text-rose-300 border border-rose-200 dark:border-rose-800'"
    >
      <div class="flex items-center gap-2.5">
        <CheckCircle2 class="w-4 h-4" />
        <span>{{ notification.text }}</span>
      </div>
      <button @click="notification = null" class="font-black text-sm">&times;</button>
    </div>

    <!-- Tab Navigasi -->
    <div class="flex items-center gap-2 border-b border-slate-200 dark:border-zinc-800 pb-2">
      <button
        @click="activeTab = 'crud'"
        class="px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer flex items-center gap-2"
        :class="activeTab === 'crud' ? 'text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:bg-slate-100 dark:hover:bg-zinc-800'"
        :style="activeTab === 'crud' ? { backgroundColor: currentTheme.primary } : {}"
      >
        <Database class="w-3.5 h-3.5" />
        <span>Daftar &amp; CRUD Titipan</span>
      </button>

      <button
        @click="activeTab = 'schema'"
        class="px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer flex items-center gap-2"
        :class="activeTab === 'schema' ? 'text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:bg-slate-100 dark:hover:bg-zinc-800'"
        :style="activeTab === 'schema' ? { backgroundColor: currentTheme.primary } : {}"
      >
        <FolderGit2 class="w-3.5 h-3.5" />
        <span>Endpoint &amp; Uji CORS / API</span>
      </button>

      <button
        @click="activeTab = 'checklist'"
        class="px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer flex items-center gap-2"
        :class="activeTab === 'checklist' ? 'text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:bg-slate-100 dark:hover:bg-zinc-800'"
        :style="activeTab === 'checklist' ? { backgroundColor: currentTheme.primary } : {}"
      >
        <Code2 class="w-3.5 h-3.5" />
        <span>Checklist Pertemuan 13</span>
      </button>

      <button
        @click="activeTab = 'seo'"
        class="px-4 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer flex items-center gap-2"
        :class="activeTab === 'seo' ? 'text-white shadow-sm' : 'text-slate-600 dark:text-zinc-400 hover:bg-slate-100 dark:hover:bg-zinc-800'"
        :style="activeTab === 'seo' ? { backgroundColor: currentTheme.primary } : {}"
      >
        <Sparkles class="w-3.5 h-3.5" />
        <span>SEO &amp; Optimasi (W14)</span>
      </button>
    </div>

    <!-- TAB 1: CRUD TITIPAN -->
    <div v-if="activeTab === 'crud'" class="space-y-6">
      <!-- 4 Kartu Ringkasan Atas -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800">
          <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-zinc-500 mb-1 flex items-center justify-between">
            <span>Total Pesanan</span>
            <span>📦</span>
          </div>
          <div class="text-xl font-black text-slate-900 dark:text-white">
            {{ stats.totalPesanan }} <span class="text-xs text-slate-400 font-bold">Item</span>
          </div>
          <p class="text-[10px] text-slate-400 dark:text-zinc-500 mt-1">{{ kategoris.length }} Kategori Menu</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800">
          <div class="text-[11px] font-black uppercase tracking-wider text-slate-400 dark:text-zinc-500 mb-1 flex items-center justify-between">
            <span>Total Tagihan Keseluruhan</span>
            <span>💰</span>
          </div>
          <div class="text-xl font-black" :style="{ color: currentTheme.primary }">
            {{ formatRupiah(stats.totalTagihanKeseluruhan) }}
          </div>
          <p class="text-[10px] text-slate-400 dark:text-zinc-500 mt-1">Termasuk ongkir &amp; diskon</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-emerald-200 dark:border-emerald-900/40 bg-emerald-50/20 dark:bg-emerald-950/10">
          <div class="text-[11px] font-black uppercase tracking-wider text-emerald-600 dark:text-emerald-400 mb-1 flex items-center justify-between">
            <span>Sudah Lunas</span>
            <span>✅</span>
          </div>
          <div class="text-xl font-black text-emerald-600 dark:text-emerald-400">
            {{ formatRupiah(stats.sudahLunas) }}
          </div>
          <p class="text-[10px] text-emerald-600/80 dark:text-emerald-400/80 mt-1">Klik badge status untuk toggle</p>
        </div>

        <div class="p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-amber-200 dark:border-amber-900/40 bg-amber-50/20 dark:bg-amber-950/10">
          <div class="text-[11px] font-black uppercase tracking-wider text-amber-600 dark:text-amber-400 mb-1 flex items-center justify-between">
            <span>Belum Lunas</span>
            <span>⏳</span>
          </div>
          <div class="text-xl font-black text-amber-600 dark:text-amber-400">
            {{ formatRupiah(stats.belumLunas) }}
          </div>
          <p class="text-[10px] text-amber-600/80 dark:text-amber-400/80 mt-1">Menunggu transfer teman</p>
        </div>
      </div>

      <!-- Filter & Search Toolbar -->
      <div class="p-4 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="relative flex-1">
          <input
            v-model="searchQuery"
            type="text"
            placeholder="Cari nama pemesan, menu, atau catatan..."
            class="w-full pl-9 pr-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800/80 border border-slate-200 dark:border-zinc-700 text-slate-800 dark:text-zinc-100 focus:outline-none focus:ring-1 focus:ring-orange-500"
          >
          <Search class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" />
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <select
            v-model="selectedKategori"
            class="px-3 py-2 rounded-xl text-xs font-bold bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-zinc-200 focus:outline-none"
          >
            <option value="all">Semua Kategori</option>
            <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">
              {{ kat.nama_kategori }}
            </option>
          </select>

          <select
            v-model="statusFilter"
            class="px-3 py-2 rounded-xl text-xs font-bold bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-700 dark:text-zinc-200 focus:outline-none"
          >
            <option value="all">Semua Status</option>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
          </select>
        </div>
      </div>

      <!-- Tabel Daftar Titipan -->
      <div class="rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <h3 class="text-sm font-black text-slate-900 dark:text-white">
              Daftar Titipan Makanan
            </h3>
            <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400">
              {{ filteredTitipans.length }} Data
            </span>
          </div>
          <span class="text-[11px] text-slate-400 dark:text-zinc-500 hidden sm:inline">
            Klik status pembayaran untuk toggle Lunas / Belum Lunas
          </span>
        </div>

        <div v-if="isLoading" class="p-12 text-center text-xs text-slate-500">
          Memuat data titipan dari RESTful API Laravel...
        </div>

        <div v-else-if="filteredTitipans.length === 0" class="p-12 text-center">
          <div class="text-5xl mb-2">🍽️</div>
          <h4 class="text-sm font-bold text-slate-700 dark:text-zinc-300">Belum ada data titipan</h4>
          <p class="text-xs text-slate-400 dark:text-zinc-500 mt-1">Tambahkan titipan baru atau ubah filter pencarian.</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-zinc-800/60 text-slate-400 uppercase text-[10px] font-black tracking-wider border-b border-slate-100 dark:border-zinc-800">
              <tr>
                <th class="py-3 px-4">Foto</th>
                <th class="py-3 px-4">Pemesan</th>
                <th class="py-3 px-4">Menu &amp; Kategori</th>
                <th class="py-3 px-4 text-center">Qty</th>
                <th class="py-3 px-4 text-right">Harga Satuan</th>
                <th class="py-3 px-4 text-right">Ongkir / Diskon</th>
                <th class="py-3 px-4 text-right">Total Tagihan</th>
                <th class="py-3 px-4 text-center">Status Bayar</th>
                <th class="py-3 px-4 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-zinc-800">
              <tr
                v-for="item in filteredTitipans"
                :key="item.id"
                class="hover:bg-slate-50/70 dark:hover:bg-zinc-800/40 transition"
              >
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <button
                    v-if="getImageSrc(item)"
                    type="button"
                    @click="openImagePreview(item)"
                    class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 dark:border-zinc-700 bg-slate-100 dark:bg-zinc-800 shadow-sm cursor-pointer block group"
                    :title="`Klik untuk memperbesar (${item.image || 'Foto menu'})`"
                  >
                    <img
                      :src="getImageSrc(item)"
                      :alt="`Foto menu ${item.nama_menu} pesanan ${item.nama_pemesan}`"
                      width="48"
                      height="48"
                      loading="lazy"
                      decoding="async"
                      class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                    >
                  </button>
                  <div
                    v-else
                    class="w-12 h-12 rounded-xl border border-dashed border-slate-200 dark:border-zinc-700 bg-slate-50 dark:bg-zinc-800/60 flex items-center justify-center text-lg text-slate-400"
                    title="Belum ada foto menu"
                  >
                    🍱
                  </div>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap">
                  <div class="flex items-center gap-2.5">
                    <div
                      class="w-7 h-7 rounded-xl flex items-center justify-center font-black text-white text-[11px]"
                      :style="{ backgroundColor: currentTheme.primary }"
                    >
                      {{ item.nama_pemesan.charAt(0).toUpperCase() }}
                    </div>
                    <span class="font-bold text-slate-800 dark:text-zinc-100">{{ item.nama_pemesan }}</span>
                  </div>
                </td>

                <td class="py-3.5 px-4">
                  <div class="font-bold text-slate-800 dark:text-zinc-100">{{ item.nama_menu }}</div>
                  <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                    <span class="inline-flex items-center text-[9px] font-black px-2 py-0.5 rounded-full bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800">
                      {{ item.kategori?.nama_kategori || getKategori(item.kategori_id).nama_kategori }}
                    </span>
                    <span v-if="item.catatan" class="text-[10px] text-slate-400 italic truncate max-w-xs">
                      "{{ item.catatan }}"
                    </span>
                  </div>
                </td>

                <td class="py-3.5 px-4 text-center font-bold text-slate-700 dark:text-zinc-300">
                  {{ item.jumlah }}
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap text-right text-slate-600 dark:text-zinc-300 font-medium">
                  {{ formatRupiah(item.harga_satuan) }}
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap text-right text-[11px]">
                  <div class="text-slate-500 dark:text-zinc-400">+ Ongkir: {{ formatRupiah(item.ongkir_proporsional) }}</div>
                  <div class="text-emerald-600 dark:text-emerald-400 font-semibold">- Diskon: {{ formatRupiah(item.diskon_proporsional) }}</div>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap text-right">
                  <span class="font-black text-slate-900 dark:text-white text-sm" :style="{ color: currentTheme.primary }">
                    {{ formatRupiah(item.total_tagihan ?? hitungTotalTagihan(item)) }}
                  </span>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap text-center">
                  <button
                    @click="handleToggleStatus(item)"
                    title="Klik untuk toggle status pembayaran"
                    class="px-2.5 py-1 rounded-full text-[11px] font-extrabold border inline-flex items-center gap-1 cursor-pointer transition"
                    :class="item.status_bayar === 'Lunas'
                      ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100'
                      : 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-800 hover:bg-amber-100'"
                  >
                    <span v-if="item.status_bayar === 'Lunas'">✓ Lunas</span>
                    <span v-else>⏳ Belum Lunas</span>
                  </button>
                </td>

                <td class="py-3.5 px-4 whitespace-nowrap text-center">
                  <div class="flex items-center justify-center gap-1.5">
                    <button
                      @click="openEditModal(item)"
                      class="px-2 py-1 rounded-lg text-[10px] font-bold text-sky-600 dark:text-sky-400 hover:bg-sky-50 dark:hover:bg-sky-950/40 transition cursor-pointer flex items-center gap-1"
                    >
                      <Pencil class="w-3 h-3" />
                      <span>Edit</span>
                    </button>
                    <button
                      @click="handleAddToCurrentRoom(item)"
                      class="px-2 py-1 rounded-lg text-[10px] font-bold text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-950/40 transition cursor-pointer flex items-center gap-1"
                    >
                      <ShoppingBag class="w-3 h-3" />
                      <span>Ke Room</span>
                    </button>
                    <button
                      @click="handleDelete(item.id, item.nama_pemesan)"
                      class="p-1 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-950/30 transition cursor-pointer"
                    >
                      <Trash2 class="w-3.5 h-3.5" />
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TAB 2: ENDPOINT & UJI INTEGRASI CORS / JWT / API -->
    <div v-else-if="activeTab === 'schema'" class="space-y-4">
      <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white flex items-center gap-2">
              <Globe class="w-4 h-4" :style="{ color: currentTheme.primary }" />
              <span>Demo &amp; Uji Integrasi CORS, JWT, dan REST API</span>
            </h3>
            <p class="text-xs text-slate-500 dark:text-zinc-400 mt-0.5">
              Uji langsung komunikasi frontend (<code class="font-mono">{{ testerOriginInfo.frontendOrigin }}</code>) ke backend Laravel secara real-time.
            </p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-[11px] font-black border self-start sm:self-auto"
            :class="testerOriginInfo.isCrossOrigin
              ? 'bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 border-purple-200 dark:border-purple-800'
              : 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800'"
          >
            {{ testerOriginInfo.isCrossOrigin ? 'CROSS-ORIGIN (CORS CHECK)' : 'SAME-ORIGIN' }}
          </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
          <div class="md:col-span-2">
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">
              Target Origin API Laravel (untuk uji CORS langsung)
            </label>
            <input
              v-model="testTargetOrigin"
              type="text"
              placeholder="http://127.0.0.1:8000"
              class="w-full px-3.5 py-2 rounded-xl text-xs font-mono bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white"
            >
          </div>
          <div class="flex items-center gap-2">
            <button
              type="button"
              @click="testTargetOrigin = 'http://127.0.0.1:8000'"
              class="flex-1 px-3 py-2 rounded-xl text-[11px] font-bold bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 hover:bg-slate-200 transition cursor-pointer"
            >
              127.0.0.1:8000
            </button>
            <button
              type="button"
              @click="testTargetOrigin = 'http://localhost:8000'"
              class="flex-1 px-3 py-2 rounded-xl text-[11px] font-bold bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 hover:bg-slate-200 transition cursor-pointer"
            >
              localhost:8000
            </button>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
          <button
            type="button"
            :disabled="isTestingApi"
            @click="runIntegrationTest('cors_health')"
            class="p-3 rounded-2xl border border-purple-200 dark:border-purple-800 bg-purple-50/70 dark:bg-purple-950/30 hover:bg-purple-100/70 text-left transition cursor-pointer disabled:opacity-50"
          >
            <div class="flex items-center justify-between text-xs font-black text-purple-700 dark:text-purple-300">
              <span>01 · Uji CORS Langsung</span>
              <Play class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-purple-600/80 dark:text-purple-400/80 mt-1 font-mono">GET /api/health</p>
          </button>

          <button
            type="button"
            :disabled="isTestingApi"
            @click="runIntegrationTest('get_titipans')"
            class="p-3 rounded-2xl border border-sky-200 dark:border-sky-800 bg-sky-50/70 dark:bg-sky-950/30 hover:bg-sky-100/70 text-left transition cursor-pointer disabled:opacity-50"
          >
            <div class="flex items-center justify-between text-xs font-black text-sky-700 dark:text-sky-300">
              <span>02 · GET Data Titipan</span>
              <Play class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-sky-600/80 dark:text-sky-400/80 mt-1 font-mono">GET /api/titipans + JWT</p>
          </button>

          <button
            type="button"
            :disabled="isTestingApi"
            @click="runIntegrationTest('jwt_me')"
            class="p-3 rounded-2xl border border-emerald-200 dark:border-emerald-800 bg-emerald-50/70 dark:bg-emerald-950/30 hover:bg-emerald-100/70 text-left transition cursor-pointer disabled:opacity-50"
          >
            <div class="flex items-center justify-between text-xs font-black text-emerald-700 dark:text-emerald-300">
              <span>03 · JWT Valid (/me)</span>
              <ShieldCheck class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-emerald-600/80 dark:text-emerald-400/80 mt-1 font-mono">Authorization: Bearer ...</p>
          </button>

          <button
            type="button"
            :disabled="isTestingApi"
            @click="runIntegrationTest('jwt_unauth')"
            class="p-3 rounded-2xl border border-rose-200 dark:border-rose-800 bg-rose-50/70 dark:bg-rose-950/30 hover:bg-rose-100/70 text-left transition cursor-pointer disabled:opacity-50"
          >
            <div class="flex items-center justify-between text-xs font-black text-rose-700 dark:text-rose-300">
              <span>04 · JWT Tanpa Token (401)</span>
              <ShieldCheck class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-rose-600/80 dark:text-rose-400/80 mt-1 font-mono">GET /api/titipans (tanpa header)</p>
          </button>

          <button
            type="button"
            @click="openAddModal"
            class="p-3 rounded-2xl border border-orange-200 dark:border-orange-800 bg-orange-50/70 dark:bg-orange-950/30 hover:bg-orange-100/70 text-left transition cursor-pointer"
          >
            <div class="flex items-center justify-between text-xs font-black text-orange-700 dark:text-orange-300">
              <span>05 · CREATE + FormData</span>
              <Plus class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-orange-600/80 dark:text-orange-400/80 mt-1 font-mono">Buka modal tambah titipan</p>
          </button>

          <button
            type="button"
            @click="activeTab = 'crud'"
            class="p-3 rounded-2xl border border-amber-200 dark:border-amber-800 bg-amber-50/70 dark:bg-amber-950/30 hover:bg-amber-100/70 text-left transition cursor-pointer"
          >
            <div class="flex items-center justify-between text-xs font-black text-amber-700 dark:text-amber-300">
              <span>06 · UPDATE &amp; DELETE</span>
              <Pencil class="w-3.5 h-3.5" />
            </div>
            <p class="text-[11px] text-amber-600/80 dark:text-amber-400/80 mt-1 font-mono">Ke tabel CRUD titipan</p>
          </button>
        </div>

        <div
          v-if="testResult"
          class="rounded-2xl border overflow-hidden"
          :class="testResult.ok ? 'border-emerald-200 dark:border-emerald-800' : 'border-rose-200 dark:border-rose-800'"
        >
          <div
            class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs font-bold"
            :class="testResult.ok ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300' : 'bg-rose-50 dark:bg-rose-950/40 text-rose-800 dark:text-rose-300'"
          >
            <span>{{ testResult.label }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-white/80 dark:bg-zinc-900/60">
              {{ testResult.statusText }}
            </span>
          </div>
          <div class="px-4 py-2 bg-slate-50 dark:bg-zinc-800/70 text-[11px] text-slate-600 dark:text-zinc-300 border-t border-slate-200/70 dark:border-zinc-700/70">
            <div><strong class="font-bold">URL:</strong> <code class="font-mono">{{ testResult.url }}</code></div>
            <div class="mt-0.5">{{ testResult.note }}</div>
          </div>
          <pre class="p-4 bg-slate-950 text-emerald-300 text-[11px] font-mono overflow-x-auto max-h-64 overflow-y-auto">{{ testResult.json }}</pre>
        </div>
      </div>

      <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
        <h3 class="text-base font-black text-slate-900 dark:text-white">Daftar Endpoint RESTful API (<code class="font-mono text-sm">backend/routes/api.php</code>)</h3>
        <div class="overflow-x-auto text-xs">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-200 dark:border-zinc-700 text-slate-500 uppercase text-[10px]">
                <th class="py-2 pr-4">Method</th>
                <th class="py-2 pr-4">Endpoint</th>
                <th class="py-2 pr-4">Status Code</th>
                <th class="py-2">Fungsi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-zinc-800 font-mono">
              <tr><td class="py-2 pr-4 font-bold text-purple-600">GET</td><td class="py-2 pr-4">/api/health</td><td class="py-2 pr-4">200</td><td class="py-2 font-sans">Public health check &amp; info CORS allowed origins</td></tr>
              <tr><td class="py-2 pr-4 font-bold text-emerald-600">GET</td><td class="py-2 pr-4">/api/kategoris</td><td class="py-2 pr-4">200</td><td class="py-2 font-sans">Daftar kategori dropdown (JWT)</td></tr>
              <tr><td class="py-2 pr-4 font-bold text-emerald-600">GET</td><td class="py-2 pr-4">/api/titipans</td><td class="py-2 pr-4">200</td><td class="py-2 font-sans">Semua titipan + relasi kategori &amp; total_tagihan</td></tr>
              <tr><td class="py-2 pr-4 font-bold text-sky-600">POST</td><td class="py-2 pr-4">/api/titipans</td><td class="py-2 pr-4">201 / 422</td><td class="py-2 font-sans">Tambah titipan baru (<code class="font-mono">multipart/form-data</code> + upload <code class="font-mono">image</code>)</td></tr>
              <tr><td class="py-2 pr-4 font-bold text-emerald-600">GET</td><td class="py-2 pr-4">/api/titipans/{id}</td><td class="py-2 pr-4">200 / 404</td><td class="py-2 font-sans">Detail 1 titipan beserta <code class="font-mono">image</code> &amp; <code class="font-mono">image_url</code></td></tr>
              <tr><td class="py-2 pr-4 font-bold text-amber-600">PUT/PATCH</td><td class="py-2 pr-4">/api/titipans/{id}</td><td class="py-2 pr-4">200 / 422 / 404</td><td class="py-2 font-sans">Update data, ganti foto (<code class="font-mono">POST</code> + <code class="font-mono">_method=PUT</code>) &amp; toggle status bayar</td></tr>
              <tr><td class="py-2 pr-4 font-bold text-rose-600">DELETE</td><td class="py-2 pr-4">/api/titipans/{id}</td><td class="py-2 pr-4">200 / 404</td><td class="py-2 font-sans">Hapus titipan &amp; bersihkan file gambar di disk <code class="font-mono">public</code></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- TAB 3: CHECKLIST PERTEMUAN 13 (13 KRITERIA INTERAKTIF) -->
    <div v-else-if="activeTab === 'checklist'" class="space-y-4">
      <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white">Checklist Sprint 11 — Pertemuan 13 (CORS &amp; API Integration)</h3>
            <p class="text-xs text-slate-500 dark:text-zinc-400">Centang setiap kriteria saat melakukan demo end-to-end (tersimpan otomatis di browser).</p>
          </div>
          <span
            class="px-3 py-1 rounded-full text-xs font-black border self-start sm:self-auto"
            :class="checklistDoneCount === checklistItems.length
              ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800'
              : 'bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/40 dark:text-orange-300 dark:border-orange-800'"
          >
            {{ checklistDoneCount }} / {{ checklistItems.length }} selesai
          </span>
        </div>

        <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden">
          <div
            class="h-full rounded-full transition-all duration-300"
            :style="{
              width: `${Math.round((checklistDoneCount / checklistItems.length) * 100)}%`,
              backgroundColor: checklistDoneCount === checklistItems.length ? '#10b981' : currentTheme.primary
            }"
          />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
          <label
            v-for="item in checklistItems"
            :key="item.id"
            class="p-3 rounded-xl border flex items-start gap-3 text-xs cursor-pointer transition select-none"
            :class="item.done
              ? 'border-emerald-200 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-slate-800 dark:text-zinc-100'
              : 'border-slate-200 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/50 text-slate-600 dark:text-zinc-300'"
          >
            <input
              type="checkbox"
              :checked="item.done"
              @change="toggleChecklistItem(item.id)"
              class="mt-0.5 accent-emerald-600 shrink-0"
            >
            <span><strong>{{ String(item.id).padStart(2, '0') }}.</strong> {{ item.text }}</span>
          </label>
        </div>

        <div class="p-4 rounded-2xl bg-slate-900 text-white text-xs space-y-1">
          <div class="text-[10px] font-black uppercase tracking-wider text-orange-300">Definition of Done</div>
          <p class="font-bold">Frontend Vue.js 3 berhasil berkomunikasi penuh dengan REST API Laravel untuk menampilkan dan mengelola data titipan (GET, POST + FormData, PUT, DELETE, JWT, dan CORS tanpa error).</p>
        </div>
      </div>
    </div>

    <!-- TAB 4: SEO & FRONTEND OPTIMIZATION (PERTEMUAN 14 / SPRINT 12) -->
    <div v-else-if="activeTab === 'seo'" class="space-y-4">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <!-- Search Preview & Generator URL Slug -->
        <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
          <h3 class="text-base font-black text-slate-900 dark:text-white">Preview Hasil Pencarian &amp; Slug URL</h3>
          <div class="p-4 rounded-2xl bg-slate-50 dark:bg-zinc-800/70 border border-slate-200 dark:border-zinc-700 space-y-1">
            <div class="text-[11px] font-semibold text-emerald-700 dark:text-emerald-400">https://nitipdong.id{{ generatedSlug }}</div>
            <div class="text-base font-bold text-sky-700 dark:text-sky-400">NitipDong — Aplikasi Titip Makanan Bareng &amp; Split Bill Otomatis</div>
            <p class="text-xs text-slate-600 dark:text-zinc-300 leading-relaxed">
              Kumpulkan pesanan sirkelmu, hitung auto-split ongkir &amp; diskon secara adil, dan pantau status pembayaran teman secara real-time.
            </p>
          </div>
          <div class="space-y-2">
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500">Generator Slug Menu Titipan</label>
            <input
              v-model="slugInput"
              type="text"
              placeholder="Contoh: Nasi Padang Rendang Daging + Perkedel"
              class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white"
            >
            <div class="p-3 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-xs font-mono text-emerald-800 dark:text-emerald-300">
              {{ generatedSlug }}
            </div>
          </div>
        </div>

        <!-- Core Web Vitals & Technical SEO Summary -->
        <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
          <h3 class="text-base font-black text-slate-900 dark:text-white">Core Web Vitals &amp; Technical SEO</h3>
          <div class="grid grid-cols-3 gap-2.5">
            <div class="p-3 rounded-2xl bg-sky-50 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800">
              <div class="text-lg font-black text-sky-700 dark:text-sky-300">LCP</div>
              <p class="text-[10px] text-slate-600 dark:text-zinc-300 mt-0.5">Hero image -85% (2,95 MB → 427 KB) + fetchpriority="high".</p>
            </div>
            <div class="p-3 rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800">
              <div class="text-lg font-black text-amber-700 dark:text-amber-300">INP</div>
              <p class="text-[10px] text-slate-600 dark:text-zinc-300 mt-0.5">Event listener scroll passive &amp; requestAnimationFrame.</p>
            </div>
            <div class="p-3 rounded-2xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800">
              <div class="text-lg font-black text-emerald-700 dark:text-emerald-300">CLS</div>
              <p class="text-[10px] text-slate-600 dark:text-zinc-300 mt-0.5">Atribut width &amp; height eksplisit pada logo &amp; thumbnail.</p>
            </div>
          </div>
          <div class="text-xs space-y-1.5 text-slate-600 dark:text-zinc-300">
            <div><strong class="text-slate-900 dark:text-white">robots.txt:</strong> <code class="font-mono text-orange-600 dark:text-orange-400">public/robots.txt</code> &amp; <code class="font-mono text-orange-600 dark:text-orange-400">backend/public/robots.txt</code></div>
            <div><strong class="text-slate-900 dark:text-white">sitemap.xml:</strong> <code class="font-mono text-orange-600 dark:text-orange-400">public/sitemap.xml</code> &amp; route dinamis <code class="font-mono text-orange-600 dark:text-orange-400">GET /sitemap.xml</code></div>
            <div><strong class="text-slate-900 dark:text-white">Canonical &amp; OG:</strong> Terpasang di <code class="font-mono text-orange-600 dark:text-orange-400">index.html</code> + Blade views + JSON-LD.</div>
          </div>
        </div>
      </div>

      <!-- Checklist Audit SEO Interaktif (10 Kriteria) -->
      <div class="p-6 rounded-3xl bg-white dark:bg-zinc-900 border border-slate-200/80 dark:border-zinc-800 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div>
            <h3 class="text-base font-black text-slate-900 dark:text-white">Checklist Audit SEO — Pertemuan 14 (Sprint 12)</h3>
            <p class="text-xs text-slate-500 dark:text-zinc-400">Audit halaman NitipDong sebelum deployment (tersimpan otomatis di browser).</p>
          </div>
          <span class="px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 self-start sm:self-auto">
            {{ seoAuditDoneCount }} / {{ seoAuditItems.length }} ({{ seoAuditScore }}%)
          </span>
        </div>

        <div class="w-full h-2 rounded-full bg-slate-100 dark:bg-zinc-800 overflow-hidden">
          <div
            class="h-full rounded-full transition-all duration-300"
            :style="{
              width: `${seoAuditScore}%`,
              backgroundColor: seoAuditScore === 100 ? '#10b981' : currentTheme.primary
            }"
          />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
          <label
            v-for="item in seoAuditItems"
            :key="item.id"
            class="p-3 rounded-xl border flex items-start gap-3 text-xs cursor-pointer transition select-none"
            :class="item.done
              ? 'border-emerald-200 dark:border-emerald-800 bg-emerald-50/50 dark:bg-emerald-950/20 text-slate-800 dark:text-zinc-100'
              : 'border-slate-200 dark:border-zinc-800 hover:bg-slate-50 dark:hover:bg-zinc-800/50 text-slate-600 dark:text-zinc-300'"
          >
            <input
              type="checkbox"
              :checked="item.done"
              @change="toggleSeoAuditItem(item.id)"
              class="mt-0.5 accent-emerald-600 shrink-0"
            >
            <span><strong>{{ String(item.id).padStart(2, '0') }}.</strong> {{ item.text }}</span>
          </label>
        </div>
      </div>
    </div>

    <!-- MODAL TAMBAH TITIPAN (CREATE + VALIDASI 422) -->
    <div
      v-if="showAddModal"
      class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-zinc-800">
          <div class="flex items-center gap-2">
            <span class="text-xl">📝</span>
            <h3 class="text-base font-black text-slate-900 dark:text-white">Tambah Titipan Baru</h3>
          </div>
          <button @click="showAddModal = false" class="w-7 h-7 rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-500 flex items-center justify-center font-bold">&times;</button>
        </div>

        <div v-if="formErrorMessage" class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs space-y-1">
          <div class="font-bold">{{ formErrorMessage }}</div>
          <ul v-if="Object.keys(formErrors).length" class="list-disc list-inside">
            <li v-for="(msgs, field) in formErrors" :key="field">{{ msgs[0] }}</li>
          </ul>
        </div>

        <form @submit.prevent="handleCreateTitipan" class="space-y-3.5" novalidate>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Nama Pemesan</label>
              <input v-model="newForm.nama_pemesan" type="text" placeholder="Contoh: Syauqi / Nadia"
                class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
              <p v-if="formErrors.nama_pemesan" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.nama_pemesan[0] }}</p>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
              <select v-model="newForm.kategori_id"
                class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
                <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">{{ kat.nama_kategori }}</option>
              </select>
              <p v-if="formErrors.kategori_id" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.kategori_id[0] }}</p>
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Nama Menu</label>
            <input v-model="newForm.nama_menu" type="text" placeholder="Contoh: Ayam Geprek Sambal Korek + Es Teh"
              class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            <p v-if="formErrors.nama_menu" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.nama_menu[0] }}</p>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Jumlah</label>
              <input v-model="newForm.jumlah" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
              <p v-if="formErrors.jumlah" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.jumlah[0] }}</p>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Harga (Rp)</label>
              <input v-model="newForm.harga_satuan" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
              <p v-if="formErrors.harga_satuan" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.harga_satuan[0] }}</p>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Ongkir</label>
              <input v-model="newForm.ongkir_proporsional" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Diskon</label>
              <input v-model="newForm.diskon_proporsional" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Status Bayar</label>
              <select v-model="newForm.status_bayar" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Catatan</label>
              <input v-model="newForm.catatan" type="text" placeholder="Contoh: Sambal dipisah" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Foto Menu / Bukti Titipan <span class="text-rose-500">*</span></label>
            <div class="flex items-center gap-3 p-3 rounded-2xl border border-dashed" :class="formErrors.image ? 'border-rose-400 bg-rose-50/40 dark:bg-rose-950/20' : 'border-slate-300 dark:border-zinc-700 bg-slate-50/80 dark:bg-zinc-800/60'">
              <div class="w-16 h-16 rounded-xl bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 flex items-center justify-center overflow-hidden shrink-0">
                <img v-if="addImagePreview" :src="addImagePreview" alt="Preview foto menu" class="w-full h-full object-cover">
                <ImagePlus v-else class="w-6 h-6 text-slate-400" />
              </div>
              <div class="flex-1 min-w-0">
                <input
                  ref="addFileInputRef"
                  type="file"
                  accept="image/*"
                  @change="handleAddImageChange"
                  class="block w-full text-[11px] text-slate-600 dark:text-zinc-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer cursor-pointer"
                >
                <p class="text-[10px] text-slate-400 mt-1">Wajib gambar (JPG/PNG/WebP/GIF) • Maks 2048 KB (2 MB).</p>
                <p v-if="formErrors.image" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.image[0] }}</p>
              </div>
            </div>
          </div>

          <div class="p-3 rounded-xl bg-slate-50 dark:bg-zinc-800/80 flex items-center justify-between text-xs">
            <span class="font-bold text-slate-500">Estimasi Total Tagihan:</span>
            <span class="font-black text-sm" :style="{ color: currentTheme.primary }">{{ formatRupiah(hitungTotalTagihan(newForm)) }}</span>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-zinc-800">
            <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
            <button type="submit" :disabled="isSubmitting" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md cursor-pointer disabled:opacity-50" :style="{ backgroundColor: currentTheme.primary }">
              {{ isSubmitting ? 'Menyimpan...' : 'Simpan Titipan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL EDIT TITIPAN (UPDATE + VALIDASI 422) -->
    <div
      v-if="showEditModal"
      class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-zinc-800">
          <div class="flex items-center gap-2">
            <span class="text-xl">✏️</span>
            <h3 class="text-base font-black text-slate-900 dark:text-white">Edit Titipan #{{ editForm.id }}</h3>
          </div>
          <button @click="showEditModal = false" class="w-7 h-7 rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-500 flex items-center justify-center font-bold">&times;</button>
        </div>

        <div v-if="formErrorMessage" class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 text-xs space-y-1">
          <div class="font-bold">{{ formErrorMessage }}</div>
          <ul v-if="Object.keys(formErrors).length" class="list-disc list-inside">
            <li v-for="(msgs, field) in formErrors" :key="field">{{ msgs[0] }}</li>
          </ul>
        </div>

        <form @submit.prevent="handleUpdateTitipan" class="space-y-3.5" novalidate>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Nama Pemesan</label>
              <input v-model="editForm.nama_pemesan" type="text" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
              <p v-if="formErrors.nama_pemesan" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.nama_pemesan[0] }}</p>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Kategori</label>
              <select v-model="editForm.kategori_id" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
                <option v-for="kat in kategoris" :key="kat.id" :value="kat.id">{{ kat.nama_kategori }}</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Nama Menu</label>
            <input v-model="editForm.nama_menu" type="text" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            <p v-if="formErrors.nama_menu" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.nama_menu[0] }}</p>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Jumlah</label>
              <input v-model="editForm.jumlah" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
              <p v-if="formErrors.jumlah" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.jumlah[0] }}</p>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Harga (Rp)</label>
              <input v-model="editForm.harga_satuan" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Ongkir</label>
              <input v-model="editForm.ongkir_proporsional" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Diskon</label>
              <input v-model="editForm.diskon_proporsional" type="number" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Status Bayar</label>
              <select v-model="editForm.status_bayar" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
                <option value="Belum Lunas">Belum Lunas</option>
                <option value="Lunas">Lunas</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Catatan</label>
              <input v-model="editForm.catatan" type="text" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
            </div>
          </div>

          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Foto Menu / Bukti Titipan <span class="text-slate-400 font-semibold normal-case">(Opsional saat edit)</span></label>
            <div class="flex items-center gap-3 p-3 rounded-2xl border border-dashed" :class="formErrors.image ? 'border-rose-400 bg-rose-50/40 dark:bg-rose-950/20' : 'border-slate-300 dark:border-zinc-700 bg-slate-50/80 dark:bg-zinc-800/60'">
              <div class="w-16 h-16 rounded-xl bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 flex items-center justify-center overflow-hidden shrink-0">
                <img v-if="editImagePreview || getImageSrc(editForm)" :src="editImagePreview || getImageSrc(editForm)" alt="Preview foto menu" class="w-full h-full object-cover">
                <ImagePlus v-else class="w-6 h-6 text-slate-400" />
              </div>
              <div class="flex-1 min-w-0">
                <p v-if="editForm.image && !editImagePreview" class="text-[10px] font-mono text-orange-600 dark:text-orange-400 truncate mb-1">
                  Path: {{ editForm.image }}
                </p>
                <input
                  ref="editFileInputRef"
                  type="file"
                  accept="image/*"
                  @change="handleEditImageChange"
                  class="block w-full text-[11px] text-slate-600 dark:text-zinc-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-500 file:text-white hover:file:bg-orange-600 file:cursor-pointer cursor-pointer"
                >
                <p class="text-[10px] text-slate-400 mt-1">Kosongkan jika tidak ingin mengganti foto • Maks 2048 KB.</p>
                <p v-if="formErrors.image" class="text-[11px] text-rose-600 font-semibold mt-1">{{ formErrors.image[0] }}</p>
              </div>
            </div>
          </div>

          <div class="p-3 rounded-xl bg-slate-50 dark:bg-zinc-800/80 flex items-center justify-between text-xs">
            <span class="font-bold text-slate-500">Total Tagihan Baru:</span>
            <span class="font-black text-sm" :style="{ color: currentTheme.primary }">{{ formatRupiah(hitungTotalTagihan(editForm)) }}</span>
          </div>

          <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-zinc-800">
            <button type="button" @click="showEditModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
            <button type="submit" :disabled="isSubmitting" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md cursor-pointer disabled:opacity-50" :style="{ backgroundColor: currentTheme.primary }">
              {{ isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- MODAL AUTO-SPLIT ONGKIR & DISKON -->
    <div
      v-if="showSplitModal"
      class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-zinc-800">
          <div class="flex items-center gap-2">
            <span class="text-xl">🧮</span>
            <h3 class="text-base font-black text-slate-900 dark:text-white">Auto-Split Ongkir &amp; Diskon</h3>
          </div>
          <button @click="showSplitModal = false" class="w-7 h-7 rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-500 flex items-center justify-center font-bold">&times;</button>
        </div>

        <p class="text-xs text-slate-500 dark:text-zinc-400">
          Membagi total ongkir dan diskon promo secara merata ke seluruh <strong>{{ titipans.length }} pesanan</strong> dan menyimpannya ke database Laravel.
        </p>

        <div class="space-y-3">
          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Total Ongkir Keseluruhan (Rp)</label>
            <input v-model="splitTotalOngkir" type="number" min="0" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
          </div>
          <div>
            <label class="block text-[11px] font-black uppercase tracking-wider text-slate-500 mb-1">Total Diskon Promo (Rp)</label>
            <input v-model="splitTotalDiskon" type="number" min="0" class="w-full px-3.5 py-2 rounded-xl text-xs bg-slate-50 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-slate-900 dark:text-white">
          </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-zinc-800">
          <button type="button" @click="showSplitModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
          <button @click="handleApplyAutoSplit" :disabled="isSubmitting" class="px-4 py-2 rounded-xl text-xs font-black text-white shadow-md cursor-pointer disabled:opacity-50" :style="{ backgroundColor: currentTheme.primary }">
            {{ isSubmitting ? 'Menghitung...' : 'Terapkan & Sinkron ke DB' }}
          </button>
        </div>
      </div>
    </div>

    <!-- MODAL LIGHTBOX PREVIEW FOTO MENU -->
    <div
      v-if="previewImageModal"
      @click.self="previewImageModal = null"
      class="fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div class="bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl">
        <div class="px-5 py-3.5 border-b border-slate-100 dark:border-zinc-800 flex items-center justify-between gap-3">
          <div class="min-w-0">
            <h3 class="text-sm font-black text-slate-900 dark:text-white truncate">{{ previewImageModal.title }}</h3>
            <p class="text-[11px] font-mono text-orange-600 dark:text-orange-400 truncate">{{ previewImageModal.path }}</p>
          </div>
          <button
            type="button"
            @click="previewImageModal = null"
            class="w-8 h-8 rounded-full bg-slate-100 dark:bg-zinc-800 text-slate-600 dark:text-zinc-300 flex items-center justify-center cursor-pointer"
          >
            <X class="w-4 h-4" />
          </button>
        </div>
        <div class="bg-slate-950 flex items-center justify-center max-h-[70vh] overflow-hidden">
          <img :src="previewImageModal.src" :alt="previewImageModal.title" class="max-h-[70vh] w-auto object-contain">
        </div>
      </div>
    </div>

  </div>
</template>
