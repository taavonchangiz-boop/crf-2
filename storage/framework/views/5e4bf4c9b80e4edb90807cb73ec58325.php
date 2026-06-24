<?php $__env->startSection('title', 'مدیریت کالاها و انبار'); ?>
<?php $__env->startSection('heading', 'مدیریت کالاها و انبار'); ?>
<?php $__env->startSection('subtitle', 'ثبت کالا، کنترل موجودی و روش محاسبه قیمت'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="border-radius:18px;padding:18px 22px;">
    <form method="get" style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:12px;margin:0;">
        <div style="display:flex;gap:10px;flex:1;min-width:260px;flex-wrap:wrap;">
            <div style="flex:1;min-width:180px;">
                <label style="font-weight:bold;color:var(--txt);">جستجوی کالا</label>
                <input name="search" value="<?php echo e(request('search')); ?>" placeholder="نام کالا یا کد کالا">
            </div>
            <button class="btn btn-primary" style="padding:10px 24px;">جستجو</button>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a class="btn btn-ghost" style="padding:10px 16px;border-color:<?php echo e(request('formula') ? 'var(--acc)' : ''); ?>;color:<?php echo e(request('formula') ? 'var(--acc)' : ''); ?>" href="<?php echo e(url('/app/products?formula=1')); ?>">فقط کالاهای محاسباتی</a>
            <a class="btn btn-ghost" style="padding:10px 16px;border-color:<?php echo e(request('low') ? '#ef4444' : ''); ?>;color:<?php echo e(request('low') ? '#ef4444' : ''); ?>" href="<?php echo e(url('/app/products?low=1')); ?>">موجودی رو به اتمام (<?php echo \Modules\Core\Support\Num::fa($lowCount); ?>)</a>
            <?php if(request('search') || request('low') || request('formula')): ?>
                <a class="btn btn-ghost" href="<?php echo e(url('/app/products')); ?>">نمایش همه</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<div class="card" style="border-radius:22px;padding:26px;background:var(--panel);">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;border-bottom:1px solid var(--line);padding-bottom:14px;">
        <div style="font-size:1.6rem;">➕</div>
        <h3 style="margin:0;font-size:1.2rem;font-weight:900;color:var(--txt);">ثبت کالای جدید</h3>
    </div>

    <form method="post" action="<?php echo e(url('/app/products')); ?>">
        <?php echo csrf_field(); ?>
        <div class="grid grid-4" style="gap:14px;margin-bottom:18px;">
            <div style="grid-column:span 2;"><label style="font-weight:700;color:var(--txt);">نام کالا <span style="color:var(--bad);">*</span></label><input name="name" required placeholder="مثال: دستبند نقره یا پرده زبرا"></div>
            <div><label style="font-weight:700;color:var(--txt);">کد کالا</label><input name="sku" class="ltr" placeholder="مثال: 101" style="text-align:right;"></div>
            <div><label style="font-weight:700;color:var(--txt);">دسته‌بندی</label><input name="category" placeholder="مثال: طلا و جواهر یا دکوراسیون"></div>
        </div>

        <div style="background:var(--panel2);border:1px solid var(--line);padding:20px;border-radius:18px;margin-bottom:20px;">
            <label style="font-size:.95rem;font-weight:900;color:var(--acc);margin-bottom:12px;display:block;">روش محاسبه قیمت نهایی</label>
            <select id="formulaTypeSelect" name="formula_type" onchange="toggleFormulaInputs()" style="width:100%;background:var(--panel);border:2px solid var(--line);font-size:.95rem;font-weight:700;padding:12px;border-radius:12px;color:var(--txt);margin-bottom:16px;">
                <option value="standard">قیمت ثابت</option>
                <option value="gold_jewelry">طلا</option>
                <option value="silver_jewelry">نقره</option>
                <option value="standard_math">سایر کالاهای محاسباتی</option>
            </select>

            <div id="standardBox" class="formula-box">
                <div class="grid grid-2" style="gap:14px;">
                    <div><label style="font-weight:700;color:var(--txt);">قیمت فروش (به <?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</label><input name="price" type="number" class="ltr" value="0" style="font-size:1.1rem;font-weight:bold;color:#10b981;text-align:right;"></div>
                    <div><label style="font-weight:700;color:var(--txt);">قیمت خرید (به <?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</label><input name="cost_price" type="number" class="ltr" value="0" style="text-align:right;"></div>
                </div>
            </div>

            <div id="metalBox" class="formula-box" style="display:none;background:rgba(56,189,248,.05);border:1px solid rgba(56,189,248,.2);padding:18px;border-radius:14px;">
                <h4 id="metalBoxTitle" style="margin:0 0 8px;color:#7dd3fc;font-size:1rem;">مشخصات کالا</h4>
                <p id="metalBoxHint" class="muted" style="margin:0 0 14px;font-size:.85rem;">نرخ روز در زمان محاسبه به شکل خودکار خوانده می‌شود.</p>
                <div class="grid grid-4" style="gap:14px;">
                    <div><label id="metalWeightLabel" style="font-weight:800;color:var(--txt);">وزن قطعه (گرم)</label><input name="live_gold_weight" type="number" step="0.001" placeholder="مثال: 4.250" class="ltr" style="font-size:1.1rem;font-weight:bold;color:#38bdf8;text-align:right;"></div>
                    <div><label id="metalAjratLabel" style="font-weight:800;color:var(--txt);">اجرت ساخت (به <?php echo \Modules\Core\Support\Money::unitLabel(); ?>)</label><input name="live_gold_ajrat" type="number" placeholder="مثال: 350000" class="ltr" style="text-align:right;"></div>
                    <div><label id="metalProfitLabel" style="font-weight:800;color:var(--txt);">سود فروشگاه</label><input id="metalProfitInput" name="live_gold_profit" type="number" step="0.01" value="<?php echo e($defaultGoldProfit); ?>" class="ltr" style="text-align:right;"></div>
                    <div><label id="metalTaxLabel" style="font-weight:800;color:var(--txt);">مالیات</label><input id="metalTaxInput" name="metal_tax_rate" type="number" step="0.01" value="<?php echo e($defaultGoldTax); ?>" class="ltr" style="text-align:right;"></div>
                </div>
            </div>

            <div id="mathBox" class="formula-box" style="display:none;background:rgba(16,185,129,.05);border:1px solid rgba(16,185,129,.2);padding:18px;border-radius:14px;">
                <p class="muted" style="margin:0 0 14px;font-size:.85rem;">برای این گروه از کالاها، نام چیزهایی که باید از مشتری بگیرید در بخش تنظیمات مشخص می‌شود و اینجا در فرمول استفاده می‌کنید.</p>
                <label style="font-weight:800;color:var(--ok);">فرمول قیمت</label>
                <input name="formula" placeholder="مثال: (طول * عرض * 180000) + 50000" class="ltr" style="font-size:1.1rem;font-family:inherit;color:#10b981;direction:rtl;text-align:right;padding:12px;">
                <small class="muted" style="display:block;margin-top:8px;font-size:.8rem;">می‌توانید از جمع، تفریق، ضرب، تقسیم و پرانتز استفاده کنید.</small>

                <div style="margin-top:16px;">
                    <b style="display:block;margin-bottom:8px;color:var(--txt);">نام‌های آماده از بخش تنظیمات</b>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        <?php $__currentLoopData = $customFormulaFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="badge b-ok" style="font-size:.8rem;"><?php echo e($fieldName); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-2" style="gap:14px;">
            <div><label style="font-weight:700;">موجودی اولیه</label><input name="stock" type="number" placeholder="مثال: 50" class="ltr" style="text-align:right;"></div>
            <div><label style="font-weight:700;">هشدار کمبود موجودی</label><input name="min_stock" type="number" placeholder="مثال: 5" class="ltr" style="text-align:right;"></div>
        </div>

        <div style="text-align:left;margin-top:20px;">
            <button type="submit" class="btn btn-primary" style="padding:12px 36px;font-size:1.05rem;font-weight:900;border-radius:14px;box-shadow:0 8px 25px rgba(56,189,248,.3);">ثبت کالا</button>
        </div>
    </form>
</div>

<div class="card" style="border-radius:22px;padding:22px;">
    <h3 style="margin:0 0 16px;font-size:1.2rem;font-weight:900;">فهرست کالاها</h3>
    <div class="table-wrap">
    <table style="width:100%;border-spacing:0 8px;border-collapse:separate;">
        <thead>
            <tr style="color:var(--mut);font-size:.85rem;">
                <th style="padding-bottom:10px;">نام کالا</th>
                <th style="padding-bottom:10px;">کد کالا</th>
                <th style="padding-bottom:10px;">دسته‌بندی</th>
                <th style="padding-bottom:10px;">روش قیمت‌گذاری</th>
                <th style="padding-bottom:10px;">خلاصه</th>
                <th style="padding-bottom:10px;">موجودی</th>
                <th style="padding-bottom:10px;text-align:left;">جزئیات</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr style="background:var(--panel2);box-shadow:0 4px 12px rgba(0,0,0,.08);transition:.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <td style="padding:14px;border-radius:0 14px 14px 0;"><b style="color:var(--txt);font-size:1.05rem;"><?php echo e($p->name); ?></b></td>
                <td style="padding:14px;" class="ltr"><?php echo e($p->sku ?? '—'); ?></td>
                <td style="padding:14px;" class="muted"><?php echo e($p->category ?? '—'); ?></td>
                <td style="padding:14px;">
                    <?php if($p->formula_type === 'gold_jewelry'): ?>
                        <span class="badge b-warn" style="font-size:.8rem;">طلا</span>
                    <?php elseif($p->formula_type === 'silver_jewelry'): ?>
                        <span class="badge b-ok" style="font-size:.8rem;">نقره</span>
                    <?php elseif($p->is_formula_based): ?>
                        <span class="badge b-ok" style="font-size:.8rem;">سایر کالاهای محاسباتی</span>
                    <?php else: ?>
                        <span class="badge b-mut" style="font-size:.8rem;">قیمت ثابت</span>
                    <?php endif; ?>
                </td>
                <td style="padding:14px;">
                    <?php if(in_array($p->formula_type, ['gold_jewelry', 'silver_jewelry'])): ?>
                        <small style="color:#38bdf8;font-weight:bold;">وزن: <?php echo \Modules\Core\Support\Num::fa($p->live_gold_weight); ?> گرم</small>
                    <?php elseif($p->is_formula_based): ?>
                        <code style="font-size:.78rem;color:#10b981;"><?php echo e($p->formula); ?></code>
                    <?php else: ?>
                        <b style="color:var(--ok);font-size:1.05rem;"><?php echo \Modules\Core\Support\Money::show($p->price); ?> <?php echo \Modules\Core\Support\Money::unitLabel(); ?></b>
                    <?php endif; ?>
                </td>
                <td style="padding:14px;"><span style="font-size:1.05rem;font-weight:bold;color:<?php echo e($p->isLowStock() ? 'var(--bad)' : 'var(--txt)'); ?>"><?php echo \Modules\Core\Support\Num::fa($p->stock ?? '—'); ?></span></td>
                <td style="padding:14px;text-align:left;border-radius:14px 0 0 14px;"><a href="<?php echo e(url('/app/products/'.$p->id)); ?>" class="btn btn-primary" style="padding:8px 16px;font-size:.85rem;font-weight:800;border-radius:10px;">مشاهده</a></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="empty">هنوز کالایی ثبت نشده است.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
    <div style="margin-top:18px;"><?php echo e($products->withQueryString()->links()); ?></div>
</div>

<script>
const داده_فلز = {
    gold_jewelry: {
        عنوان: 'مشخصات کالای طلا',
        راهنما: 'نرخ روز طلا هنگام محاسبه به شکل خودکار خوانده می‌شود.',
        برچسب_وزن: 'وزن قطعه طلا (گرم)',
        برچسب_اجرت: 'اجرت ساخت (به <?php echo e($unitLabel); ?>)',
        برچسب_سود: 'سود فروشگاه',
        برچسب_مالیات: 'مالیات',
        سود: '<?php echo e($defaultGoldProfit); ?>',
        مالیات: '<?php echo e($defaultGoldTax); ?>'
    },
    silver_jewelry: {
        عنوان: 'مشخصات کالای نقره',
        راهنما: 'نرخ روز نقره هنگام محاسبه به شکل خودکار خوانده می‌شود.',
        برچسب_وزن: 'وزن قطعه نقره (گرم)',
        برچسب_اجرت: 'اجرت ساخت (به <?php echo e($unitLabel); ?>)',
        برچسب_سود: 'سود فروشگاه',
        برچسب_مالیات: 'مالیات',
        سود: '<?php echo e($defaultSilverProfit); ?>',
        مالیات: '<?php echo e($defaultSilverTax); ?>'
    }
};

function تنظیم_باکس_فلز(نوع) {
    const داده = داده_فلز[نوع];
    if (!داده) return;
    document.getElementById('metalBoxTitle').textContent = داده.عنوان;
    document.getElementById('metalBoxHint').textContent = داده.راهنما;
    document.getElementById('metalWeightLabel').textContent = داده.برچسب_وزن;
    document.getElementById('metalAjratLabel').textContent = داده.برچسب_اجرت;
    document.getElementById('metalProfitLabel').textContent = داده.برچسب_سود;
    document.getElementById('metalTaxLabel').textContent = داده.برچسب_مالیات;
    document.getElementById('metalProfitInput').value = داده.سود;
    document.getElementById('metalTaxInput').value = داده.مالیات;
}

function toggleFormulaInputs() {
    const val = document.getElementById('formulaTypeSelect').value;
    document.querySelectorAll('.formula-box').forEach(el => el.style.display = 'none');

    if (val === 'gold_jewelry' || val === 'silver_jewelry') {
        document.getElementById('metalBox').style.display = 'block';
        تنظیم_باکس_فلز(val);
    } else if (val === 'standard_math') {
        document.getElementById('mathBox').style.display = 'block';
    } else {
        document.getElementById('standardBox').style.display = 'block';
    }
}

toggleFormulaInputs();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/demohwir/public_html/crm/resources/views/app/products.blade.php ENDPATH**/ ?>