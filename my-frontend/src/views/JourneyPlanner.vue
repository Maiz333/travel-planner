<template>
  <div class="journey-page">
    <Navbar />

    <main class="journey-container">
      <section class="journey-hero" aria-labelledby="journey-heading">
        <div class="journey-hero-copy">
          <span class="journey-overline"><span class="journey-spark"></span> JAUNS · MARŠRUTU PLĀNOTĀJS</span>
          <h1 id="journey-heading">No pirmā soļa<br /><span>līdz galamērķim.</span></h1>
          <p>
            Izplāno visu ceļojumu vienuviet: ceļu līdz lidostai vai stacijai,
            starptautisko braucienu un transportu galamērķī.
          </p>
          <div class="journey-features" aria-label="Plānotāja iespējas">
            <span>✈ Lidojumi</span>
            <span>🚆 Vilcieni</span>
            <span>🚌 Autobusi</span>
            <span>🚋 Pilsētas transports</span>
          </div>
        </div>

        <div class="journey-hero-card" aria-label="Maršruta piemērs">
          <div class="journey-card-top">
            <span>MARŠRUTA PRIEKŠSKATĪJUMS</span>
            <span class="journey-demo-tag">PIEMĒRS</span>
          </div>
          <div class="journey-city-line">
            <div><span class="journey-city-code">RIX</span><small>Rīga</small></div>
            <div class="journey-flight-symbol" aria-hidden="true">✈</div>
            <div><span class="journey-city-code">PAR</span><small>Parīze</small></div>
          </div>
          <div class="journey-example-steps">
            <span><span class="journey-mini-dot"></span> Ceļš līdz lidostai</span>
            <span><span class="journey-mini-dot"></span> Starptautiskais lidojums</span>
            <span><span class="journey-mini-dot"></span> Transports galamērķī</span>
          </div>
          <p class="journey-example-note">Ilustratīvs piemērs, nevis pieejams reiss.</p>
        </div>
      </section>

      <section class="journey-search-panel" aria-labelledby="journey-search-title">
        <div class="journey-section-heading">
          <div>
            <span class="journey-section-kicker">SĀC PLĀNOŠANU</span>
            <h2 id="journey-search-title">Kurp dosimies?</h2>
          </div>
          <span class="journey-step-label">01 / MARŠRUTS</span>
        </div>

        <form class="journey-form" @submit.prevent="prepareRoute">
          <label class="journey-field">
            <span>No kurienes?</span>
            <input v-model.trim="form.from" type="text" autocomplete="off" required minlength="2" maxlength="100" placeholder="Piemēram, Rīga" />
          </label>
          <label class="journey-field">
            <span>Uz kurieni?</span>
            <input v-model.trim="form.to" type="text" autocomplete="off" required minlength="2" maxlength="100" placeholder="Piemēram, Parīze" />
          </label>
          <label class="journey-field">
            <span>Izbraukšanas datums</span>
            <input v-model="form.date" type="date" :min="minDate" required />
          </label>
          <label class="journey-field">
            <span>Galvenais transports</span>
            <select v-model="form.transport">
              <option value="flight">Lidmašīna</option>
              <option value="train">Vilciens</option>
              <option value="bus">Autobuss</option>
            </select>
          </label>
          <label class="journey-field">
            <span>Ceļotāji</span>
            <select v-model.number="form.travelers">
              <option v-for="count in 6" :key="count" :value="count">{{ count }}</option>
            </select>
          </label>
          <button class="journey-primary-btn" type="submit">Izveidot maršruta priekšskatījumu <span aria-hidden="true">→</span></button>
        </form>
        <p v-if="error" class="journey-error" role="alert">{{ error }}</p>
        <p class="journey-form-footnote">
          Šobrīd darbojas maršruta struktūras priekšskatījums. Reālus biļešu piedāvājumus, cenas un kustības sarakstus pievienosim nākamajos posmos.
        </p>
      </section>

      <section v-if="preview" class="journey-results" aria-live="polite" aria-labelledby="journey-results-title">
        <div class="journey-section-heading journey-results-heading">
          <div>
            <span class="journey-section-kicker">TAVS CEĻOJUMS</span>
            <h2 id="journey-results-title">{{ preview.from }} <span class="journey-direction">→</span> {{ preview.to }}</h2>
            <p>{{ formatDate(preview.date) }} · {{ preview.travelers }} {{ preview.travelers === 1 ? 'ceļotājs' : 'ceļotāji' }}</p>
          </div>
          <span class="journey-preview-tag">PLĀNA UZMETUMS</span>
        </div>

        <div class="journey-timeline">
          <article v-for="step in previewSteps" :key="step.number" class="journey-timeline-item">
            <span class="journey-timeline-number">{{ step.number }}</span>
            <div class="journey-timeline-icon" aria-hidden="true">{{ step.icon }}</div>
            <div class="journey-timeline-text">
              <h3>{{ step.title }}</h3>
              <p>{{ step.description }}</p>
            </div>
            <span class="journey-pending">Vēl nav pieejams</span>
          </article>
        </div>
        <div class="journey-info-bar">
          <span aria-hidden="true">ⓘ</span>
          <p>Šeit vēl netiek rādīti īsti reisi, biļetes, pieturas vai pārsēšanās. Nākamajā etapā pieslēgsim transporta datu avotu un aizstāsim šo uzmetumu ar reāliem maršruta variantiem.</p>
        </div>
      </section>

      <section class="journey-next-section" aria-label="Turpmākās iespējas">
        <div><span>02</span><strong>Biļešu meklēšana</strong><small>Reisi, pārvadātāji un cenas</small></div>
        <div><span>03</span><strong>Vietējais transports</strong><small>Pieturas un pārsēšanās</small></div>
        <div><span>04</span><strong>Pilns maršruts kartē</strong><small>Viss ceļojums vienuviet</small></div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue'
import Navbar from '../components/Navbar.vue'

const getLocalDate = () => {
  const now = new Date()
  const year = now.getFullYear()
  const month = String(now.getMonth() + 1).padStart(2, '0')
  const day = String(now.getDate()).padStart(2, '0')
  return `${year}-${month}-${day}`
}

const minDate = getLocalDate()
const form = reactive({
  from: 'Rīga',
  to: 'Parīze',
  date: '',
  transport: 'flight',
  travelers: 1
})

const error = ref('')
const preview = ref(null)

const transportLabels = {
  flight: { icon: '✈', name: 'Lidojums', departure: 'lidosta vai izlidošanas vieta', arrival: 'lidosta' },
  train: { icon: '🚆', name: 'Brauciens ar vilcienu', departure: 'dzelzceļa stacija', arrival: 'stacija' },
  bus: { icon: '🚌', name: 'Brauciens ar autobusu', departure: 'autoosta vai pietura', arrival: 'autoosta' }
}

const previewSteps = computed(() => {
  if (!preview.value) return []
  const selection = transportLabels[preview.value.transport]
  return [
    {
      number: '01', icon: '📍', title: 'Ceļš līdz izbraukšanas vietai',
      description: `${preview.value.from}: kā nokļūt līdz vietai (${selection.departure}), no kuras sāksies brauciens.`
    },
    {
      number: '02', icon: selection.icon, title: selection.name,
      description: `${preview.value.from} → ${preview.value.to}. Pārvadātājs, reisi, cenas un pārsēšanās būs redzami pēc API pieslēgšanas.`
    },
    {
      number: '03', icon: '🚋', title: 'Pilsētas transports',
      description: `${preview.value.to}: kā no ierašanās vietas (${selection.arrival}) nokļūt līdz izvēlētajai viesnīcai vai apskates objektam.`
    },
    {
      number: '04', icon: '🏁', title: 'Galamērķis',
      description: 'Pēdējais posms līdz viesnīcai vai apskates vietai ar precīzu adresi un karti.'
    }
  ]
})

function prepareRoute() {
  error.value = ''
  const from = form.from.trim()
  const to = form.to.trim()

  if (!from || !to || from.toLocaleLowerCase() === to.toLocaleLowerCase()) {
    preview.value = null
    error.value = 'Lūdzu, norādi divas atšķirīgas pilsētas.'
    return
  }
  if (!form.date || form.date < getLocalDate()) {
    preview.value = null
    error.value = 'Lūdzu, izvēlies šodienu vai vēlāku datumu.'
    return
  }

  preview.value = { from, to, date: form.date, transport: form.transport, travelers: form.travelers }
}

function formatDate(dateString) {
  return new Intl.DateTimeFormat('lv-LV', { year: 'numeric', month: 'long', day: 'numeric', timeZone: 'UTC' })
    .format(new Date(`${dateString}T12:00:00Z`))
}
</script>

<style scoped>
.journey-page { min-height: 100vh; color: var(--text-main); background: var(--page-gradient); }
.journey-container { max-width: 1340px; padding: 42px 30px 90px; margin: 0 auto; }
.journey-hero { display: grid; grid-template-columns: 1.15fr .85fr; align-items: center; gap: 34px; padding: 64px 66px; border-radius: 30px; color: #fff; background: radial-gradient(circle at 85% 15%, rgba(44,207,196,.27), transparent 35%), linear-gradient(130deg,#10213d,#111a35 65%,#142f47); overflow: hidden; box-shadow: 0 30px 70px rgba(4,15,32,.23); }
.journey-overline { display: inline-flex; align-items: center; gap: 10px; letter-spacing: 2px; font-size: 11px; font-weight: 800; color: #8de9dd; }
.journey-spark { height: 8px; width: 8px; background:#72e9d5; box-shadow: 0 0 0 5px rgba(114,233,213,.12); border-radius:50%; }
.journey-hero h1 { margin: 24px 0 20px; font-size: clamp(35px, 4.5vw, 64px); line-height: 1.06; letter-spacing: -.045em; font-weight: 900; }
.journey-hero h1 span { color: #71e0d4; }
.journey-hero-copy > p { margin: 0; max-width: 515px; font-size: 16px; line-height: 1.75; color: #c7d3e7; }
.journey-features { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 29px; }
.journey-features span { padding: 10px 13px; border: 1px solid rgba(255,255,255,.15); background: rgba(255,255,255,.065); border-radius: 99px; font-size: 12px; color: #e8f5f6; }
.journey-hero-card { background: rgba(255,255,255,.975); color: #18253c; border: 1px solid rgba(255,255,255,.9); border-radius: 23px; padding: 29px; box-shadow: 0 27px 60px rgba(4,12,32,.2); transform: rotate(1.5deg); }
.journey-card-top { display:flex; justify-content:space-between; gap: 12px; align-items: center; color:#72819a; font-size:10px; font-weight:800; letter-spacing:1px; }
.journey-demo-tag { background:#dff7f1; color:#147866; border-radius:40px; padding:7px 10px; }
.journey-city-line { display:flex; justify-content:space-between; align-items:center; gap:18px; padding:37px 0 30px; border-bottom:1px dashed #d7dfe8; }
.journey-city-line > div:first-child, .journey-city-line > div:last-child { display:flex; flex-direction:column; gap:5px; }
.journey-city-line > div:last-child { align-items: flex-end; }
.journey-city-code { font-size: clamp(33px,4vw,48px); font-weight:900; letter-spacing:-2px; line-height:1; }
.journey-city-line small { color: #7b899d; font-size: 13px; }
.journey-flight-symbol { font-size:27px; color:#0dbbad; position:relative; }
.journey-example-steps { padding: 23px 0 3px; display:grid; gap:14px; }
.journey-example-steps > span { display:flex; align-items:center; gap:10px; color:#40546b; font-size:13px; }
.journey-mini-dot { width:10px; height:10px; background:#30c2b2; border:3px solid #d6f4ef; box-sizing:content-box; border-radius:50%; }
.journey-example-note { margin:20px 0 0; color:#8792a3; font-size:11px; }
.journey-search-panel { padding: 37px 38px 32px; border: 1px solid var(--border-color); background: var(--card-bg-strong); border-radius: 26px; box-shadow: var(--shadow); margin-top: 33px; }
.journey-section-heading { display:flex; align-items:flex-end; justify-content:space-between; gap:20px; margin-bottom:27px; }
.journey-section-kicker { color:#26b8a7; font-size:11px; font-weight:900; letter-spacing:1.9px; }
.journey-section-heading h2 { margin:9px 0 0; font-size:clamp(24px, 3vw, 34px); line-height:1.15; font-weight:850; letter-spacing:-1px; }
.journey-step-label { font-size:11px; letter-spacing:1px; color:var(--text-muted); font-weight:800; }
.journey-form { display:grid; grid-template-columns: repeat(6,minmax(0,1fr)); gap:14px; align-items:end; }
.journey-field { display:flex; flex-direction:column; gap:10px; grid-column:span 2; font-size:12px; font-weight:750; }
.journey-field:nth-child(4), .journey-field:nth-child(5) { grid-column:span 2; }
.journey-field input, .journey-field select { height:50px; width:100%; padding:0 14px; border:1px solid var(--border-color); border-radius:12px; background:var(--input-bg); color:var(--text-main); font:inherit; font-size:14px; outline:none; }
.journey-field input:focus, .journey-field select:focus { border-color:#1ac0ad; box-shadow:0 0 0 3px rgba(26,192,173,.12); }
.journey-primary-btn { grid-column:span 2; display:flex; align-items:center; justify-content:center; gap:10px; min-height:50px; padding:10px 15px; border:0; border-radius:12px; background:linear-gradient(120deg,#0cbaa7,#00a9a1); color:white; font-size:13px; line-height:1.25; font-weight:800; cursor:pointer; box-shadow:0 12px 23px rgba(0,169,161,.19); }
.journey-primary-btn:hover { filter:brightness(1.05); transform:translateY(-1px); }
.journey-primary-btn span { font-size:21px; }
.journey-form-footnote { margin:21px 0 0; color:var(--text-muted); font-size:12px; line-height:1.65; }
.journey-error { margin:14px 0 0; color:#ef6279; font-weight:700; font-size:13px; }
.journey-results { margin-top:36px; padding:36px 38px; border:1px solid var(--border-color); background:var(--card-bg-strong); border-radius:26px; box-shadow:var(--shadow); }
.journey-results-heading { align-items:center; }
.journey-results-heading p { color:var(--text-muted); margin:10px 0 0; font-size:13px; }
.journey-direction { color:#23c2b1; }
.journey-preview-tag { font-size:10px; padding:9px 11px; color:#14b5a6; background:rgba(35,194,177,.11); border-radius:40px; font-weight:800; letter-spacing:1px; }
.journey-timeline { display:grid; gap:12px; }
.journey-timeline-item { display:flex; align-items:center; gap:18px; padding:19px 23px; border:1px solid var(--border-color); border-radius:16px; background:var(--card-bg); }
.journey-timeline-number { font-size:13px; color:var(--text-muted); font-weight:800; }
.journey-timeline-icon { display:grid; place-items:center; flex:none; width:49px; height:49px; background:rgba(21,188,170,.11); border-radius:13px; font-size:22px; }
.journey-timeline-text { flex:1; min-width:0; }
.journey-timeline-text h3 { margin:0 0 7px; font-size:15px; font-weight:800; }
.journey-timeline-text p { margin:0; font-size:12px; line-height:1.65; color:var(--text-muted); }
.journey-pending { flex:none; text-align:center; font-size:11px; color:var(--text-muted); border:1px solid var(--border-color); padding:9px 10px; border-radius:30px; }
.journey-info-bar { display:flex; gap:12px; align-items:flex-start; background:rgba(32,180,164,.08); border:1px solid rgba(32,180,164,.17); border-radius:14px; padding:14px 17px; margin-top:20px; }
.journey-info-bar > span { color:#18b6a5; font-size:20px; }
.journey-info-bar p { margin:0; font-size:12px; line-height:1.75; color:var(--text-muted); }
.journey-next-section { margin-top:28px; display:grid; grid-template-columns: repeat(3,1fr); gap:14px; }
.journey-next-section > div { display:flex; flex-direction:column; gap:9px; padding:22px; border:1px solid var(--border-color); border-radius:18px; background:var(--card-bg); }
.journey-next-section span { color:#21bfae; font-weight:900; font-size:13px; }
.journey-next-section strong { font-size:15px; font-weight:800; }
.journey-next-section small { color:var(--text-muted); font-size:12px; }
@media (max-width:1100px) { .journey-hero { padding:45px 40px; } .journey-form { grid-template-columns:repeat(4,minmax(0,1fr)); } .journey-field { grid-column:span 2; } .journey-primary-btn { grid-column:span 4; } }
@media (max-width:800px) { .journey-container { padding:20px 15px 60px; } .journey-hero { grid-template-columns:1fr; padding:40px 25px; gap:28px; } .journey-hero-card { transform:none; max-width:520px; width:100%; } .journey-search-panel, .journey-results { padding:26px 19px; } .journey-next-section { grid-template-columns:1fr; } }
@media (max-width:540px) { .journey-form { grid-template-columns:1fr; } .journey-field, .journey-primary-btn { grid-column:span 1 !important; } .journey-section-heading { align-items:flex-start; } .journey-step-label { display:none; } .journey-timeline-item { align-items:flex-start; flex-wrap:wrap; gap:10px; padding:15px; } .journey-timeline-text { flex-basis:calc(100% - 100px); } .journey-pending { margin-left:57px; } .journey-preview-tag { display:none; } .journey-hero h1 { font-size:37px; } }
</style>
