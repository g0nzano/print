<?php
$initialPrinters = [
    [
        'id' => 'PR-001',
        'name' => 'Kyocera Atlas',
        'model' => 'ECOSYS M3645idn',
        'type' => 'Mono',
        'sector' => 'Finanzas',
        'status' => 'Activo',
        'registeredAt' => '2024-03-12',
        'counters' => ['black' => 142350, 'color' => 0],
        'alerts' => ['Fusor 82%', 'Tóner 18%'],
        'pieces' => [
            [
                'type' => 'Tóner',
                'installedAt' => '2024-05-10',
                'life' => 10000,
                'counterStart' => 135000,
            ],
            [
                'type' => 'Fusor',
                'installedAt' => '2023-11-02',
                'life' => 150000,
                'counterStart' => 0,
            ],
            [
                'type' => 'Unidad de imagen',
                'installedAt' => '2024-01-18',
                'life' => 80000,
                'counterStart' => 85000,
            ],
        ],
    ],
    [
        'id' => 'PR-002',
        'name' => 'Ricoh Nova',
        'model' => 'IM C4500',
        'type' => 'Color',
        'sector' => 'Marketing',
        'status' => 'En servicio',
        'registeredAt' => '2024-02-01',
        'counters' => ['black' => 72300, 'color' => 58400],
        'alerts' => ['Malla 74%'],
        'pieces' => [
            [
                'type' => 'Tóner',
                'installedAt' => '2024-04-20',
                'life' => 9000,
                'counterStart' => 65000,
            ],
            [
                'type' => 'Malla',
                'installedAt' => '2023-09-14',
                'life' => 120000,
                'counterStart' => 0,
            ],
        ],
    ],
    [
        'id' => 'PR-003',
        'name' => 'HP Forge',
        'model' => 'LaserJet 600 M601',
        'type' => 'Mono',
        'sector' => 'Logística',
        'status' => 'Activo',
        'registeredAt' => '2023-12-11',
        'counters' => ['black' => 181200, 'color' => 0],
        'alerts' => ['Unidad de imagen 68%'],
        'pieces' => [
            [
                'type' => 'Tóner',
                'installedAt' => '2024-03-02',
                'life' => 12000,
                'counterStart' => 169000,
            ],
            [
                'type' => 'Unidad de imagen',
                'installedAt' => '2024-02-14',
                'life' => 90000,
                'counterStart' => 110000,
            ],
        ],
    ],
];

$usageRecords = [
    [
        'id' => 'US-042',
        'printerId' => 'PR-001',
        'date' => '2024-08-02',
        'previous' => 140200,
        'current' => 142350,
        'user' => 'mramirez',
    ],
    [
        'id' => 'US-055',
        'printerId' => 'PR-002',
        'date' => '2024-08-05',
        'previous' => 70500,
        'current' => 72300,
        'user' => 'jperez',
    ],
    [
        'id' => 'US-058',
        'printerId' => 'PR-003',
        'date' => '2024-08-08',
        'previous' => 179900,
        'current' => 181200,
        'user' => 'agalvez',
    ],
];

$partChanges = [
    [
        'id' => 'PC-101',
        'printerId' => 'PR-001',
        'type' => 'Tóner',
        'date' => '2024-05-10',
        'counter' => 135000,
        'life' => 10000,
        'technician' => 'L. Vega',
        'notes' => 'Reemplazo por bajo rendimiento.',
    ],
    [
        'id' => 'PC-118',
        'printerId' => 'PR-002',
        'type' => 'Malla',
        'date' => '2024-04-02',
        'counter' => 65000,
        'life' => 120000,
        'technician' => 'S. Ortiz',
        'notes' => 'Se detectó desgaste irregular.',
    ],
];

$auditTrail = [
    [
        'id' => 'AU-701',
        'action' => 'Actualización de contador',
        'printerId' => 'PR-001',
        'before' => 140200,
        'after' => 142350,
        'user' => 'mramirez',
        'date' => '2024-08-02 09:20',
    ],
    [
        'id' => 'AU-715',
        'action' => 'Cambio de pieza',
        'printerId' => 'PR-002',
        'before' => 'Malla 64%',
        'after' => 'Malla 0%',
        'user' => 'sortiz',
        'date' => '2024-04-02 16:45',
    ],
    [
        'id' => 'AU-736',
        'action' => 'Ajuste de umbral',
        'printerId' => 'Global',
        'before' => 'Alerta 85%',
        'after' => 'Alerta 80%',
        'user' => 'admin',
        'date' => '2024-07-10 11:10',
    ],
];

$translations = [
    'es' => [
        'title' => 'Control Técnico de Impresoras',
        'login' => 'Acceso técnico',
        'email' => 'Correo',
        'password' => 'Contraseña',
        'remember' => 'Recordarme',
        'signIn' => 'Ingresar',
        'dashboard' => 'Dashboard',
        'printers' => 'Impresoras',
        'usage' => 'Registro de uso',
        'parts' => 'Reemplazos',
        'reports' => 'Informes',
        'audit' => 'Auditoría',
        'settings' => 'Configuraciones',
    ],
    'en' => [
        'title' => 'Printer Technical Control',
        'login' => 'Technical login',
        'email' => 'Email',
        'password' => 'Password',
        'remember' => 'Remember me',
        'signIn' => 'Sign in',
        'dashboard' => 'Dashboard',
        'printers' => 'Printers',
        'usage' => 'Usage log',
        'parts' => 'Parts',
        'reports' => 'Reports',
        'audit' => 'Audit',
        'settings' => 'Settings',
    ],
];

$language = $_GET['lang'] ?? 'es';
if (!array_key_exists($language, $translations)) {
    $language = 'es';
}

$role = $_GET['role'] ?? 'Admin';
$text = $translations[$language];

function calculateUsage(array $record): array
{
    $printed = $record['current'] - $record['previous'];
    return [
        'printed' => $printed,
        'accumulated' => $record['current'],
    ];
}

function calculatePieceStatus(array $printer, array $piece): array
{
    $current = $printer['counters']['black'];
    $consumed = max(0, $current - $piece['counterStart']);
    $percent = min(100, (int) round(($consumed / $piece['life']) * 100));
    $remaining = max(0, $piece['life'] - $consumed);
    return [
        'consumed' => $consumed,
        'percent' => $percent,
        'remaining' => $remaining,
    ];
}

function calculateToner(array $printer): array
{
    $toner = null;
    foreach ($printer['pieces'] as $piece) {
        if ($piece['type'] === 'Tóner') {
            $toner = $piece;
            break;
        }
    }

    if ($toner === null) {
        return ['percent' => 0, 'remaining' => 0];
    }

    $status = calculatePieceStatus($printer, $toner);
    return ['percent' => $status['percent'], 'remaining' => $status['remaining']];
}

$totalPages = array_reduce(
    $initialPrinters,
    fn ($sum, $printer) => $sum + $printer['counters']['black'],
    0
);

$tonerConsumed = array_reduce(
    $initialPrinters,
    fn ($sum, $printer) => $sum + calculateToner($printer)['percent'],
    0
);

$upcomingParts = [];
foreach ($initialPrinters as $printer) {
    foreach ($printer['pieces'] as $piece) {
        $status = calculatePieceStatus($printer, $piece);
        if ($status['percent'] >= 70) {
            $upcomingParts[] = ['printer' => $printer, 'piece' => $piece, 'status' => $status];
        }
    }
}

$alerts = array_reduce(
    $initialPrinters,
    fn ($sum, $printer) => $sum + count($printer['alerts']),
    0
);

$heavyWear = [];
foreach ($initialPrinters as $printer) {
    $heavyWear[] = ['printer' => $printer, 'toner' => calculateToner($printer)['percent']];
}

usort($heavyWear, fn ($a, $b) => $b['toner'] <=> $a['toner']);
$heavyWear = array_slice($heavyWear, 0, 3);

$avgToner = count($initialPrinters) ? round($tonerConsumed / count($initialPrinters)) : 0;

$baseQuery = http_build_query(['lang' => $language, 'role' => $role]);
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language); ?>">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($text['title']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              ink: {
                900: "#0B0F1A",
                800: "#101827",
                700: "#142033",
                600: "#1E2A44",
              },
              steel: {
                50: "#F5F7FA",
                200: "#CBD5E1",
                400: "#94A3B8",
                500: "#64748B",
              },
              signal: {
                500: "#2563EB",
                600: "#1D4ED8",
                700: "#1E40AF",
              },
              alert: {
                400: "#FBBF24",
                500: "#F59E0B",
                600: "#D97706",
              },
              danger: {
                500: "#EF4444",
                600: "#DC2626",
              },
              success: {
                500: "#10B981",
              },
            },
            boxShadow: {
              soft: "0 20px 40px rgba(15, 23, 42, 0.35)",
            },
            fontFamily: {
              sans: ["Inter", "system-ui", "sans-serif"],
            },
          },
        },
      };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <body class="bg-ink-900 text-steel-50">
    <div class="min-h-screen bg-gradient-to-br from-ink-900 via-ink-800 to-ink-900 text-steel-50">
      <div class="grid gap-6 lg:grid-cols-[320px_1fr]">
        <aside class="flex flex-col gap-6 border-b border-ink-700/60 bg-ink-900/90 p-6 lg:min-h-screen lg:border-b-0 lg:border-r">
          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-steel-500">Printer Ops</p>
            <h1 class="mt-2 text-2xl font-semibold"><?= htmlspecialchars($text['title']); ?></h1>
          </div>
          <div class="rounded-2xl bg-ink-800/80 p-5 shadow-soft">
            <div class="flex items-center justify-between text-xs text-steel-400">
              <span>Rol activo</span>
              <select
                id="role-select"
                class="rounded-full border border-ink-700 bg-ink-900 px-3 py-1 text-xs text-steel-200"
              >
                <?php foreach (['Admin', 'Registro', 'Supervisor'] as $option): ?>
                  <option value="<?= htmlspecialchars($option); ?>" <?= $role === $option ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($option); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <p class="mt-4 text-sm text-steel-400">Acceso restringido por perfil</p>
            <div class="mt-4 space-y-2 text-sm">
              <div class="flex items-center justify-between">
                <span>Panel técnico</span>
                <span class="rounded-full bg-success-500/20 px-3 py-1 text-xs font-semibold text-success-500">Activo</span>
              </div>
              <div class="flex items-center justify-between">
                <span>Auditoría</span>
                <span class="rounded-full bg-signal-500/20 px-3 py-1 text-xs font-semibold text-signal-500">
                  <?= $role === 'Registro' ? 'Solo lectura' : 'Completo'; ?>
                </span>
              </div>
            </div>
          </div>
          <nav class="space-y-2 text-sm">
            <?php
            $navItems = [
                $text['dashboard'],
                $text['printers'],
                $text['usage'],
                $text['parts'],
                $text['reports'],
                $text['audit'],
                $text['settings'],
            ];
            foreach ($navItems as $index => $item):
            ?>
              <button
                class="flex w-full items-center justify-between rounded-xl px-4 py-3 text-left transition <?= $index === 0 ? 'bg-signal-500/20 text-signal-400' : 'text-steel-300 hover:bg-ink-800'; ?>"
              >
                <?= htmlspecialchars($item); ?>
                <span class="text-xs text-steel-500">0<?= $index + 1; ?></span>
              </button>
            <?php endforeach; ?>
          </nav>
          <div class="rounded-2xl border border-ink-700/60 bg-ink-800/60 p-5">
            <div class="flex items-center justify-between text-xs text-steel-400">
              <span>Idioma</span>
              <div class="flex gap-2">
                <button
                  type="button"
                  data-lang="es"
                  class="lang-toggle rounded-full px-3 py-1 <?= $language === 'es' ? 'bg-signal-500/30 text-signal-300' : 'bg-ink-700'; ?>"
                >
                  ES
                </button>
                <button
                  type="button"
                  data-lang="en"
                  class="lang-toggle rounded-full px-3 py-1 <?= $language === 'en' ? 'bg-signal-500/30 text-signal-300' : 'bg-ink-700'; ?>"
                >
                  EN
                </button>
              </div>
            </div>
            <p class="mt-4 text-xs text-steel-400">Tema oscuro activado · Accesible AA</p>
          </div>
        </aside>

        <main class="space-y-10 p-6 lg:p-10">
          <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <h2 class="text-2xl font-semibold"><?= htmlspecialchars($text['dashboard']); ?></h2>
              <p class="mt-1 text-sm text-steel-400">
                Resumen técnico con métricas por contador, piezas y consumo.
              </p>
            </div>
            <div class="flex items-center gap-3">
              <span class="rounded-full bg-signal-500/20 px-3 py-1 text-xs font-semibold text-signal-500">2FA</span>
              <span class="rounded-full bg-success-500/20 px-3 py-1 text-xs font-semibold text-success-500">
                Auditoría activa
              </span>
              <button class="rounded-full bg-signal-500 px-5 py-2 text-sm font-semibold text-white shadow-soft">
                Generar reporte
              </button>
            </div>
          </header>

          <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl bg-ink-800 p-6 shadow-soft">
              <div class="flex items-center justify-between">
                <p class="text-sm text-steel-400">Páginas impresas (global)</p>
                <span class="rounded-full bg-success-500/20 px-3 py-1 text-xs font-semibold text-success-500">+4.2%</span>
              </div>
              <div class="mt-4 text-3xl font-semibold"><?= number_format($totalPages, 0, ',', '.'); ?></div>
              <p class="mt-2 text-xs text-steel-400">Contadores acumulados por impresora</p>
            </div>
            <div class="rounded-2xl bg-ink-800 p-6 shadow-soft">
              <div class="flex items-center justify-between">
                <p class="text-sm text-steel-400">Consumo estimado de tóner</p>
                <span class="rounded-full bg-signal-500/20 px-3 py-1 text-xs font-semibold text-signal-500">Estable</span>
              </div>
              <div class="mt-4 text-3xl font-semibold"><?= $avgToner; ?>%</div>
              <p class="mt-2 text-xs text-steel-400">Promedio ponderado por ciclo</p>
            </div>
            <div class="rounded-2xl bg-ink-800 p-6 shadow-soft">
              <div class="flex items-center justify-between">
                <p class="text-sm text-steel-400">Piezas próximas a vencer</p>
                <span class="rounded-full bg-alert-500/20 px-3 py-1 text-xs font-semibold text-alert-400">Alerta</span>
              </div>
              <div class="mt-4 text-3xl font-semibold"><?= count($upcomingParts); ?></div>
              <p class="mt-2 text-xs text-steel-400">&gt; 70% de vida útil consumida</p>
            </div>
            <div class="rounded-2xl bg-ink-800 p-6 shadow-soft">
              <div class="flex items-center justify-between">
                <p class="text-sm text-steel-400">Alertas de mantenimiento</p>
                <span class="rounded-full bg-danger-500/20 px-3 py-1 text-xs font-semibold text-danger-500">Crítico</span>
              </div>
              <div class="mt-4 text-3xl font-semibold"><?= $alerts; ?></div>
              <p class="mt-2 text-xs text-steel-400">Pendientes de revisión</p>
            </div>
          </section>

          <section class="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
            <div class="space-y-6">
              <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                  <h2 class="text-xl font-semibold">Impresoras con mayor desgaste</h2>
                  <p class="mt-1 text-sm text-steel-400">Basado en consumo de tóner y piezas activas.</p>
                </div>
                <button class="rounded-full border border-ink-700 px-4 py-2 text-xs text-steel-300">Ver ranking</button>
              </div>
              <div class="space-y-4">
                <?php foreach ($heavyWear as $entry): ?>
                  <div class="rounded-2xl bg-ink-800/80 p-5 shadow-soft">
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm font-semibold"><?= htmlspecialchars($entry['printer']['name']); ?></p>
                        <p class="text-xs text-steel-400"><?= htmlspecialchars($entry['printer']['model']); ?></p>
                      </div>
                      <?php $toneClass = $entry['toner'] > 80 ? 'bg-danger-500/20 text-danger-500' : 'bg-alert-500/20 text-alert-400'; ?>
                      <span class="rounded-full px-3 py-1 text-xs font-semibold <?= $toneClass; ?>">
                        <?= $entry['toner']; ?>% toner
                      </span>
                    </div>
                    <div class="mt-4">
                      <div class="flex justify-between text-xs text-steel-400">
                        <span>Consumo de tóner</span>
                        <span><?= $entry['toner']; ?>%</span>
                      </div>
                      <div class="mt-2 h-2 w-full rounded-full bg-ink-700">
                        <div
                          class="h-2 rounded-full <?= $entry['toner'] > 80 ? 'bg-danger-500' : 'bg-alert-500'; ?>"
                          style="width: <?= $entry['toner']; ?>%"
                        ></div>
                      </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                      <?php foreach ($entry['printer']['alerts'] as $alert): ?>
                        <span class="rounded-full bg-alert-500/20 px-3 py-1 text-xs font-semibold text-alert-400">
                          <?= htmlspecialchars($alert); ?>
                        </span>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="rounded-2xl bg-ink-800/80 p-6 shadow-soft">
              <div>
                <h2 class="text-xl font-semibold">Login moderno</h2>
                <p class="mt-1 text-sm text-steel-400">Validación en tiempo real y 2FA opcional.</p>
              </div>
              <form class="mt-6 space-y-4" novalidate>
                <div>
                  <label class="text-xs text-steel-400" for="email-input"><?= htmlspecialchars($text['email']); ?></label>
                  <input
                    id="email-input"
                    name="email"
                    placeholder="tecnico@empresa.com"
                    class="mt-2 w-full rounded-xl border border-ink-700 bg-ink-900 px-4 py-3 text-sm text-steel-100 placeholder:text-steel-500 focus:outline-none"
                    required
                  />
                  <p class="mt-2 hidden text-xs text-danger-500" data-error="email">
                    Correo inválido.
                  </p>
                </div>
                <div>
                  <label class="text-xs text-steel-400" for="password-input"><?= htmlspecialchars($text['password']); ?></label>
                  <input
                    id="password-input"
                    name="password"
                    type="password"
                    placeholder="••••••"
                    class="mt-2 w-full rounded-xl border border-ink-700 bg-ink-900 px-4 py-3 text-sm text-steel-100 placeholder:text-steel-500 focus:outline-none"
                    minlength="6"
                    required
                  />
                  <p class="mt-2 hidden text-xs text-danger-500" data-error="password">
                    Mínimo 6 caracteres.
                  </p>
                </div>
                <div>
                  <label class="text-xs text-steel-400" for="otp-input">2FA OTP (opcional)</label>
                  <input
                    id="otp-input"
                    name="otp"
                    placeholder="000000"
                    class="mt-2 w-full rounded-xl border border-ink-700 bg-ink-900 px-4 py-3 text-sm text-steel-100 placeholder:text-steel-500 focus:outline-none"
                    minlength="6"
                  />
                  <p class="mt-2 hidden text-xs text-danger-500" data-error="otp">
                    El código debe tener 6 dígitos.
                  </p>
                </div>
                <div class="flex items-center justify-between text-xs text-steel-400">
                  <label class="flex items-center gap-2">
                    <input type="checkbox" class="h-4 w-4" />
                    <?= htmlspecialchars($text['remember']); ?>
                  </label>
                  <button type="button" class="text-signal-400">Recuperar acceso</button>
                </div>
                <button type="button" class="w-full rounded-xl bg-signal-500 py-3 text-sm font-semibold text-white shadow-soft">
                  <?= htmlspecialchars($text['signIn']); ?>
                </button>
              </form>
            </div>
          </section>

          <section class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div>
                <h2 class="text-xl font-semibold">Registro de impresoras</h2>
                <p class="mt-1 text-sm text-steel-400">Base técnica con contador inicial y piezas asociadas.</p>
              </div>
              <button class="rounded-full bg-ink-700 px-4 py-2 text-xs text-steel-200">+ Nueva impresora</button>
            </div>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
              <?php foreach ($initialPrinters as $printer): ?>
                <div class="rounded-2xl border border-ink-700/70 bg-ink-800/70 p-5">
                  <div class="flex items-start justify-between">
                    <div>
                      <p class="text-sm font-semibold"><?= htmlspecialchars($printer['name']); ?></p>
                      <p class="text-xs text-steel-400"><?= htmlspecialchars($printer['model']); ?></p>
                    </div>
                    <span class="rounded-full bg-success-500/20 px-3 py-1 text-xs font-semibold text-success-500">
                      <?= htmlspecialchars($printer['status']); ?>
                    </span>
                  </div>
                  <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-steel-400">
                    <div>
                      <p class="text-steel-500">Serie</p>
                      <p><?= htmlspecialchars($printer['id']); ?></p>
                    </div>
                    <div>
                      <p class="text-steel-500">Sector</p>
                      <p><?= htmlspecialchars($printer['sector']); ?></p>
                    </div>
                    <div>
                      <p class="text-steel-500">Tipo</p>
                      <p><?= htmlspecialchars($printer['type']); ?></p>
                    </div>
                    <div>
                      <p class="text-steel-500">Registro</p>
                      <p><?= htmlspecialchars($printer['registeredAt']); ?></p>
                    </div>
                  </div>
                  <div class="mt-4 rounded-xl bg-ink-900/60 p-3">
                    <p class="text-xs text-steel-400">Contador actual</p>
                    <p class="mt-1 text-lg font-semibold"><?= number_format($printer['counters']['black'], 0, ',', '.'); ?></p>
                  </div>
                  <div class="mt-4 space-y-2">
                    <?php foreach ($printer['pieces'] as $piece): ?>
                      <?php $status = calculatePieceStatus($printer, $piece); ?>
                      <?php
                      if ($status['percent'] > 80) {
                          $barClass = 'bg-danger-500';
                      } elseif ($status['percent'] > 60) {
                          $barClass = 'bg-alert-500';
                      } else {
                          $barClass = 'bg-success-500';
                      }
                      ?>
                      <div class="text-xs text-steel-400">
                        <div class="flex justify-between">
                          <span><?= htmlspecialchars($piece['type']); ?></span>
                          <span><?= $status['percent']; ?>%</span>
                        </div>
                        <div class="mt-1 h-1.5 w-full rounded-full bg-ink-700">
                          <div class="h-1.5 rounded-full <?= $barClass; ?>" style="width: <?= $status['percent']; ?>%"></div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </section>

          <section class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div>
                <h2 class="text-xl font-semibold">Registro de uso de impresora</h2>
                <p class="mt-1 text-sm text-steel-400">Valida contadores y calcula páginas impresas automáticamente.</p>
              </div>
              <button class="rounded-full border border-ink-700 px-4 py-2 text-xs text-steel-300">+ Nuevo registro</button>
            </div>
            <div class="overflow-hidden rounded-2xl border border-ink-700/70">
              <table class="min-w-full divide-y divide-ink-700/70 text-left text-sm">
                <thead class="bg-ink-800/80 text-xs uppercase text-steel-400">
                  <tr>
                    <th class="px-4 py-3">Impresora</th>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">Anterior</th>
                    <th class="px-4 py-3">Actual</th>
                    <th class="px-4 py-3">Impreso</th>
                    <th class="px-4 py-3">Usuario</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-ink-700/60 bg-ink-900/40">
                  <?php foreach ($usageRecords as $record): ?>
                    <?php $usage = calculateUsage($record); ?>
                    <tr>
                      <td class="px-4 py-3 font-medium text-steel-100"><?= htmlspecialchars($record['printerId']); ?></td>
                      <td class="px-4 py-3 text-steel-400"><?= htmlspecialchars($record['date']); ?></td>
                      <td class="px-4 py-3 text-steel-300"><?= number_format($record['previous'], 0, ',', '.'); ?></td>
                      <td class="px-4 py-3 text-steel-100"><?= number_format($record['current'], 0, ',', '.'); ?></td>
                      <td class="px-4 py-3">
                        <span class="rounded-full bg-success-500/20 px-3 py-1 text-xs font-semibold text-success-500">
                          +<?= number_format($usage['printed'], 0, ',', '.'); ?>
                        </span>
                      </td>
                      <td class="px-4 py-3 text-steel-400"><?= htmlspecialchars($record['user']); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>

          <section class="grid gap-6 xl:grid-cols-[1.2fr_1fr]">
            <div class="space-y-6">
              <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                  <h2 class="text-xl font-semibold">Gestión de piezas y reemplazos</h2>
                  <p class="mt-1 text-sm text-steel-400">Cada cambio crea un nuevo ciclo y guarda el desgaste real.</p>
                </div>
                <button class="rounded-full bg-signal-500/20 px-4 py-2 text-xs text-signal-300">Registrar reemplazo</button>
              </div>
              <div class="space-y-4">
                <?php foreach ($partChanges as $change): ?>
                  <div class="rounded-2xl border border-ink-700/70 bg-ink-800/60 p-5">
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm font-semibold">
                          <?= htmlspecialchars($change['type']); ?> · <?= htmlspecialchars($change['printerId']); ?>
                        </p>
                        <p class="text-xs text-steel-400"><?= htmlspecialchars($change['date']); ?></p>
                      </div>
                      <span class="rounded-full bg-signal-500/20 px-3 py-1 text-xs font-semibold text-signal-500">
                        <?= htmlspecialchars($change['technician']); ?>
                      </span>
                    </div>
                    <div class="mt-4 grid gap-2 text-xs text-steel-400 md:grid-cols-2">
                      <div>
                        <p class="text-steel-500">Contador al cambio</p>
                        <p><?= number_format($change['counter'], 0, ',', '.'); ?></p>
                      </div>
                      <div>
                        <p class="text-steel-500">Vida útil nominal</p>
                        <p><?= number_format($change['life'], 0, ',', '.'); ?> páginas</p>
                      </div>
                    </div>
                    <p class="mt-3 text-xs text-steel-400"><?= htmlspecialchars($change['notes']); ?></p>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="rounded-2xl bg-ink-800/80 p-6 shadow-soft">
              <div>
                <h2 class="text-xl font-semibold">Cálculo de consumo de tóner</h2>
                <p class="mt-1 text-sm text-steel-400">Alertas automáticas bajo 20% de vida útil.</p>
              </div>
              <div class="mt-6 space-y-4">
                <?php foreach ($initialPrinters as $printer): ?>
                  <?php $toner = calculateToner($printer); ?>
                  <?php
                  if ($toner['percent'] > 80) {
                      $tone = 'danger';
                      $toneClass = 'bg-danger-500/20 text-danger-500';
                      $barClass = 'bg-danger-500';
                  } elseif ($toner['percent'] > 60) {
                      $tone = 'warning';
                      $toneClass = 'bg-alert-500/20 text-alert-400';
                      $barClass = 'bg-alert-500';
                  } else {
                      $tone = 'success';
                      $toneClass = 'bg-success-500/20 text-success-500';
                      $barClass = 'bg-success-500';
                  }
                  ?>
                  <div class="rounded-xl bg-ink-900/60 p-4">
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm font-semibold"><?= htmlspecialchars($printer['name']); ?></p>
                        <p class="text-xs text-steel-400"><?= htmlspecialchars($printer['id']); ?></p>
                      </div>
                      <span class="rounded-full px-3 py-1 text-xs font-semibold <?= $toneClass; ?>">
                        <?= $toner['percent']; ?>% usado
                      </span>
                    </div>
                    <div class="mt-3">
                      <div class="flex justify-between text-xs text-steel-400">
                        <span>Restante estimado</span>
                        <span><?= number_format($toner['remaining'], 0, ',', '.'); ?> páginas</span>
                      </div>
                      <div class="mt-2 h-2 w-full rounded-full bg-ink-700">
                        <div class="h-2 rounded-full <?= $barClass; ?>" style="width: <?= $toner['percent']; ?>%"></div>
                      </div>
                      <?php if ($tone === 'danger'): ?>
                        <p class="mt-2 text-xs text-danger-500">
                          Consumo anormal detectado. Validar cobertura o fugas.
                        </p>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </section>

          <section class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div>
                <h2 class="text-xl font-semibold">Informes técnicos</h2>
                <p class="mt-1 text-sm text-steel-400">Reportes por período, pieza o impresora con exportaciones.</p>
              </div>
              <div class="flex flex-wrap gap-2">
                <button class="rounded-full bg-ink-700 px-3 py-2 text-xs text-steel-200">PDF</button>
                <button class="rounded-full bg-ink-700 px-3 py-2 text-xs text-steel-200">CSV</button>
                <button class="rounded-full bg-ink-700 px-3 py-2 text-xs text-steel-200">Excel</button>
              </div>
            </div>
            <div class="grid gap-4 lg:grid-cols-3">
              <div class="rounded-2xl border border-ink-700/70 bg-ink-800/70 p-5">
                <p class="text-sm font-semibold">Páginas por período</p>
                <p class="mt-2 text-xs text-steel-400">
                  Últimos 30 días: <span class="text-steel-100">28.400 páginas</span>
                </p>
                <p class="mt-2 text-xs text-steel-400">
                  Últimos 90 días: <span class="text-steel-100">72.800 páginas</span>
                </p>
              </div>
              <div class="rounded-2xl border border-ink-700/70 bg-ink-800/70 p-5">
                <p class="text-sm font-semibold">Vida útil real vs estimada</p>
                <p class="mt-2 text-xs text-steel-400">
                  Tóner promedio: <span class="text-success-500">92%</span>
                </p>
                <p class="mt-2 text-xs text-steel-400">
                  Fusor promedio: <span class="text-alert-400">78%</span>
                </p>
              </div>
              <div class="rounded-2xl border border-ink-700/70 bg-ink-800/70 p-5">
                <p class="text-sm font-semibold">Costo estimado por impresión</p>
                <p class="mt-2 text-xs text-steel-400">
                  Global: <span class="text-steel-100">$0,042</span>
                </p>
                <p class="mt-2 text-xs text-steel-400">
                  Desviación: <span class="text-danger-500">+8%</span>
                </p>
              </div>
            </div>
          </section>

          <section class="grid gap-6 xl:grid-cols-[1.2fr_1fr]">
            <div class="space-y-6">
              <div>
                <h2 class="text-xl font-semibold">Historial y auditoría</h2>
                <p class="mt-1 text-sm text-steel-400">Timeline con antes/después y acciones de reversa (mock).</p>
              </div>
              <div class="space-y-4">
                <?php foreach ($auditTrail as $item): ?>
                  <div class="rounded-2xl bg-ink-800/70 p-5">
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm font-semibold"><?= htmlspecialchars($item['action']); ?></p>
                        <p class="text-xs text-steel-400"><?= htmlspecialchars($item['printerId']); ?></p>
                      </div>
                      <span class="rounded-full bg-signal-500/20 px-3 py-1 text-xs font-semibold text-signal-500">
                        <?= htmlspecialchars($item['user']); ?>
                      </span>
                    </div>
                    <div class="mt-3 text-xs text-steel-400">
                      <p><span class="text-steel-500">Antes:</span> <?= htmlspecialchars((string) $item['before']); ?></p>
                      <p><span class="text-steel-500">Después:</span> <?= htmlspecialchars((string) $item['after']); ?></p>
                      <p class="mt-2"><?= htmlspecialchars($item['date']); ?></p>
                    </div>
                    <button class="mt-3 text-xs text-signal-400">Revertir (mock)</button>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="rounded-2xl border border-ink-700/70 bg-ink-800/70 p-6">
              <div>
                <h2 class="text-xl font-semibold">Configuraciones técnicas</h2>
                <p class="mt-1 text-sm text-steel-400">Umbrales y vida útil estándar por tipo de pieza.</p>
              </div>
              <div class="mt-6 space-y-4 text-xs text-steel-400">
                <div>
                  <p class="text-steel-500">Vida útil estándar</p>
                  <div class="mt-2 grid gap-2">
                    <div class="flex items-center justify-between rounded-xl bg-ink-900/60 px-3 py-2">
                      <span>Tóner</span>
                      <span>10.000 páginas</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-ink-900/60 px-3 py-2">
                      <span>Fusor</span>
                      <span>150.000 páginas</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-ink-900/60 px-3 py-2">
                      <span>Unidad de imagen</span>
                      <span>80.000 páginas</span>
                    </div>
                  </div>
                </div>
                <div>
                  <p class="text-steel-500">Umbrales de alerta</p>
                  <div class="mt-2 space-y-2">
                    <div class="flex items-center justify-between rounded-xl bg-ink-900/60 px-3 py-2">
                      <span>Advertencia</span>
                      <span>70%</span>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-ink-900/60 px-3 py-2">
                      <span>Crítico</span>
                      <span>85%</span>
                    </div>
                  </div>
                </div>
                <div class="rounded-xl border border-ink-700/60 bg-ink-900/60 p-4">
                  <p class="text-sm font-semibold text-steel-200">Backups</p>
                  <p class="mt-2">Diarios · Último: 2024-08-09 23:00</p>
                  <button class="mt-3 rounded-full bg-ink-700 px-4 py-2 text-xs text-steel-200">
                    Descargar respaldo
                  </button>
                </div>
              </div>
            </div>
          </section>
        </main>
      </div>
    </div>

    <script>
      const langButtons = document.querySelectorAll(".lang-toggle");
      const roleSelect = document.getElementById("role-select");

      const updateQuery = (updates) => {
        const url = new URL(window.location.href);
        Object.entries(updates).forEach(([key, value]) => {
          url.searchParams.set(key, value);
        });
        window.location.href = url.toString();
      };

      langButtons.forEach((button) => {
        button.addEventListener("click", () => {
          updateQuery({ lang: button.dataset.lang, role: roleSelect.value });
        });
      });

      roleSelect.addEventListener("change", (event) => {
        updateQuery({ lang: document.documentElement.lang, role: event.target.value });
      });

      const emailInput = document.getElementById("email-input");
      const passwordInput = document.getElementById("password-input");
      const otpInput = document.getElementById("otp-input");

      const validators = {
        email: (value) => value.includes("@"),
        password: (value) => value.length >= 6,
        otp: (value) => value.length === 0 || value.length >= 6,
      };

      const setErrorState = (input, hasError) => {
        input.classList.toggle("border-danger-500", hasError);
        input.classList.toggle("bg-danger-500/10", hasError);
        input.classList.toggle("border-ink-700", !hasError);
        input.classList.toggle("bg-ink-900", !hasError);
      };

      const attachValidation = (input, key) => {
        const error = document.querySelector(`[data-error="${key}"]`);
        const validate = () => {
          const hasError = !validators[key](input.value.trim());
          if (input.value.trim().length === 0) {
            error.classList.add("hidden");
            setErrorState(input, false);
            return;
          }
          error.classList.toggle("hidden", !hasError);
          setErrorState(input, hasError);
        };
        input.addEventListener("input", validate);
        input.addEventListener("blur", validate);
      };

      attachValidation(emailInput, "email");
      attachValidation(passwordInput, "password");
      attachValidation(otpInput, "otp");
    </script>
  </body>
</html>
