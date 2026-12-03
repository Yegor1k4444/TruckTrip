
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TruckTrip — калькулятор витрати палива та вартості рейсу</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo e(asset('css/trucktrip.css')); ?>">
</head>
<body>
<div class="page">
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                    <path d="M15 18H9"/>
                    <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                    <circle cx="17" cy="18" r="2"/>
                    <circle cx="7" cy="18" r="2"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">TruckTrip</div>
                <div class="brand-sub">Розрахунок палива та вартості рейсу фури</div>
            </div>
        </div>

        <div class="formula-note mono">
            База <?php echo e(number_format($baseConsumption, 0)); ?> л/100 км + <?php echo e(number_format($weightSurcharge, 1)); ?> л за тонну
        </div>
    </header>

    <main>
        <section class="workspace" aria-label="Калькулятор і результат">
            <div class="card">
                <div class="card-header">
                    <h1 class="card-title">Параметри рейсу</h1>
                    <span class="card-meta">Усі поля обов’язкові</span>
                </div>

                
                <form method="POST" action="<?php echo e(route('trips.store')); ?>" class="form-stack" novalidate>
                    
                    <?php echo csrf_field(); ?>

                    <div class="field">
                        <label for="truck_number">Номер фури</label>
                        <div class="input-wrap">
                            
                            <input
                                id="truck_number"
                                name="truck_number"
                                type="text"
                                value="<?php echo e(old('truck_number')); ?>"
                                placeholder="AA 4820 BK"
                                autocomplete="off"
                                maxlength="20"
                                class="input is-mono <?php $__errorArgs = ['truck_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required
                            >
                        </div>
                        
                        <?php $__errorArgs = ['truck_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="field-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="field-row">
                        <div class="field">
                            <label for="distance_km">Дистанція</label>
                            <div class="input-wrap">
                                <input
                                    id="distance_km"
                                    name="distance_km"
                                    type="number"
                                    step="0.1"
                                    min="0.1"
                                    max="50000"
                                    value="<?php echo e(old('distance_km')); ?>"
                                    placeholder="480"
                                    class="input has-unit is-mono <?php $__errorArgs = ['distance_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required
                                >
                                <span class="input-unit">км</span>
                            </div>
                            <?php $__errorArgs = ['distance_km'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="field-error"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="field">
                            <label for="cargo_weight_tons">Вага вантажу</label>
                            <div class="input-wrap">
                                <input
                                    id="cargo_weight_tons"
                                    name="cargo_weight_tons"
                                    type="number"
                                    step="0.1"
                                    min="0"
                                    max="100"
                                    value="<?php echo e(old('cargo_weight_tons')); ?>"
                                    placeholder="18.5"
                                    class="input has-unit is-mono <?php $__errorArgs = ['cargo_weight_tons'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    required
                                >
                                <span class="input-unit">т</span>
                            </div>
                            <?php $__errorArgs = ['cargo_weight_tons'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="field-error"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="diesel_price">Ціна дизеля</label>
                        <div class="input-wrap">
                            <input
                                id="diesel_price"
                                name="diesel_price"
                                type="number"
                                step="0.01"
                                min="0.01"
                                max="500"
                                value="<?php echo e(old('diesel_price')); ?>"
                                placeholder="54.50"
                                class="input has-unit is-mono <?php $__errorArgs = ['diesel_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required
                            >
                            <span class="input-unit">грн/л</span>
                        </div>
                        <?php $__errorArgs = ['diesel_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="field-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn-primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="16" height="20" x="4" y="2" rx="2"/>
                            <line x1="8" x2="16" y1="6" y2="6"/>
                            <line x1="16" x2="16" y1="14" y2="18"/>
                            <path d="M16 10h.01"/>
                            <path d="M12 10h.01"/>
                            <path d="M8 10h.01"/>
                            <path d="M12 14h.01"/>
                            <path d="M8 14h.01"/>
                            <path d="M12 18h.01"/>
                            <path d="M8 18h.01"/>
                        </svg>
                        Розрахувати рейс
                    </button>
                </form>
            </div>

            
            <div class="card result-card">
                <?php if($activeTrip): ?>
                    <?php
                        // Рахуємо частку базової витрати та надбавки за вантаж для візуальної шкали
                        $loadSurcharge = round($activeTrip->consumption_per_100km - $baseConsumption, 2);
                        $baseShare = $activeTrip->consumption_per_100km > 0
                            ? round(($baseConsumption / $activeTrip->consumption_per_100km) * 100, 1)
                            : 100;
                        $loadShare = round(100 - $baseShare, 1);
                    ?>

                    <div class="result-top">
                        <div>
                            <div class="result-total-label">
                                <?php echo e($justCalculated ? 'Розрахована вартість рейсу' : 'Останній збережений рейс'); ?>

                            </div>
                            <div class="result-total mono">
                                <?php echo e(number_format($activeTrip->total_cost, 2, ',', ' ')); ?><span class="currency">грн</span>
                            </div>
                        </div>

                        <div class="result-status">
                            <?php if($justCalculated): ?>
                                <span class="status-dot" aria-hidden="true"></span>
                            <?php endif; ?>
                            <span class="plate">
                                <span class="plate-flag" aria-hidden="true">
                                    <span class="plate-flag-top"></span>
                                    <span class="plate-flag-bottom"></span>
                                </span>
                                <span class="plate-code"><?php echo e($activeTrip->truck_number); ?></span>
                            </span>
                        </div>
                    </div>

                    <div class="metrics-grid">
                        <div class="metric-box">
                            <span class="metric-label">Витрата палива</span>
                            <span class="metric-value mono">
                                <?php echo e(number_format($activeTrip->fuel_liters, 2, ',', ' ')); ?> <span class="metric-unit">л</span>
                            </span>
                        </div>

                        <div class="metric-box">
                            <span class="metric-label">Норма з вантажем</span>
                            <span class="metric-value mono">
                                <?php echo e(number_format($activeTrip->consumption_per_100km, 2, ',', ' ')); ?> <span class="metric-unit">л/100 км</span>
                            </span>
                        </div>

                        <div class="metric-box">
                            <span class="metric-label">Вартість 1 км</span>
                            <span class="metric-value mono">
                                <?php echo e(number_format($activeTrip->cost_per_km, 2, ',', ' ')); ?> <span class="metric-unit">грн/км</span>
                            </span>
                        </div>
                    </div>

                    <div class="breakdown">
                        <div class="breakdown-head">
                            <span>Структура витрати на 100 км</span>
                            <span class="mono">
                                <?php echo e(number_format($activeTrip->distance_km, 1, ',', ' ')); ?> км ·
                                <?php echo e(number_format($activeTrip->cargo_weight_tons, 1, ',', ' ')); ?> т ·
                                <?php echo e(number_format($activeTrip->diesel_price, 2, ',', ' ')); ?> грн/л
                            </span>
                        </div>

                        <div class="bar-track" role="img" aria-label="Базова витрата <?php echo e($baseShare); ?>%, надбавка за вантаж <?php echo e($loadShare); ?>%">
                            <div class="bar-base" style="width: <?php echo e($baseShare); ?>%"></div>
                            <div class="bar-load" style="width: <?php echo e($loadShare); ?>%"></div>
                        </div>

                        <div class="breakdown-legend">
                            <span class="legend-item">
                                <span class="legend-swatch base" aria-hidden="true"></span>
                                База: <?php echo e(number_format($baseConsumption, 1, ',', ' ')); ?> л (<?php echo e($baseShare); ?>%)
                            </span>
                            <span class="legend-item">
                                <span class="legend-swatch load" aria-hidden="true"></span>
                                Вантаж: +<?php echo e(number_format($loadSurcharge, 2, ',', ' ')); ?> л (<?php echo e($loadShare); ?>%)
                            </span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card-header" style="margin-bottom: 0;">
                        <h2 class="card-title">Результат розрахунку</h2>
                        <span class="card-meta">Очікування даних</span>
                    </div>

                    <div class="empty-state">
                        <p class="empty-title">Ще немає розрахованих рейсів</p>
                        <p class="empty-desc">
                            Введіть номер фури, дистанцію, вагу вантажу й ціну дизеля зліва. Тут з’явиться точний розрахунок палива, вартості рейсу та ціни за кілометр.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        
        <section class="card history-card" aria-label="Історія останніх 10 рейсів">
            <div class="history-header">
                <h2 class="card-title">Останні 10 рейсів</h2>
                <span class="card-meta mono">
                    <?php echo e($recentTrips->count()); ?> <?php echo e($recentTrips->count() === 1 ? 'запис' : ($recentTrips->count() >= 2 && $recentTrips->count() <= 4 ? 'записи' : 'записів')); ?>

                </span>
            </div>

            <?php if($recentTrips->isNotEmpty()): ?>
                <div class="table-scroll">
                    <table class="trips-table">
                        <thead>
                            <tr>
                                <th>Фура</th>
                                <th class="align-right">Дистанція</th>
                                <th class="align-right">Вантаж</th>
                                <th class="align-right">Дизель</th>
                                <th class="align-right">Норма</th>
                                <th class="align-right">Паливо</th>
                                <th class="align-right">Вартість рейсу</th>
                                <th class="align-right">Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php $__currentLoopData = $recentTrips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="<?php echo e($justCalculated && $activeTrip && $activeTrip->id === $trip->id ? 'is-highlighted' : ''); ?>">
                                    <td>
                                        <span class="plate">
                                            <span class="plate-flag" aria-hidden="true">
                                                <span class="plate-flag-top"></span>
                                                <span class="plate-flag-bottom"></span>
                                            </span>
                                            <span class="plate-code"><?php echo e($trip->truck_number); ?></span>
                                        </span>
                                    </td>
                                    <td class="align-right mono"><?php echo e(number_format($trip->distance_km, 1, ',', ' ')); ?> км</td>
                                    <td class="align-right mono"><?php echo e(number_format($trip->cargo_weight_tons, 1, ',', ' ')); ?> т</td>
                                    <td class="align-right mono"><?php echo e(number_format($trip->diesel_price, 2, ',', ' ')); ?> грн</td>
                                    <td class="align-right mono"><?php echo e(number_format($trip->consumption_per_100km, 1, ',', ' ')); ?> л/100</td>
                                    <td class="align-right mono"><?php echo e(number_format($trip->fuel_liters, 2, ',', ' ')); ?> л</td>
                                    <td class="align-right mono cost-cell"><?php echo e(number_format($trip->total_cost, 2, ',', ' ')); ?> грн</td>
                                    <td class="align-right mono date-cell"><?php echo e($trip->created_at->format('d.m.Y H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="history-empty">
                    Історія порожня — після першого розрахунку рейси з’являться в цій таблиці.
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
<?php /**PATH D:\Project\Egor\Laravel\resources\views/trips/index.blade.php ENDPATH**/ ?>