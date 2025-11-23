<x-app-layout title="لوحة الطرف الثاني">
    <div class="card">
        <h2 style="margin-top:0;">🚚 تسجيل بيانات الوصول</h2>
        <form method="POST" action="{{ route('dashboard.party2.entries.store') }}">
            @csrf
            <div class="grid two">
                <div>
                    <label for="invoice_number">رقم الفاتورة</label>
                    <input id="invoice_number" name="invoice_number" type="text" value="{{ old('invoice_number') }}"
                        required>
                </div>
                <div>
                    <label for="arrival_date">تاريخ الوصول</label>
                    <input id="arrival_date" name="arrival_date" type="datetime-local" value="{{ old('arrival_date') }}"
                        required lang="en" step="60">
                </div>
            </div>

            <div class="grid two">
                <div>
                    <label for="weight_calculation_type">طريقة حساب الوزن</label>
                    <select id="weight_calculation_type" name="weight_calculation_type" required>
                        <option value="total" {{ old('weight_calculation_type', 'total') == 'total' ? 'selected' : '' }}>
                            وزن إجمالي</option>
                        <option value="per_item" {{ old('weight_calculation_type') == 'per_item' ? 'selected' : '' }}>وزن
                            كل صنف</option>
                    </select>
                </div>
                <div>
                    <label for="quantity_unit">وحدة القياس</label>
                    <select id="quantity_unit" name="quantity_unit" required>
                        <option value="piece" {{ old('quantity_unit', 'piece') == 'piece' ? 'selected' : '' }}>حبة
                        </option>
                        <option value="carton" {{ old('quantity_unit') == 'carton' ? 'selected' : '' }}>كرتون</option>
                        <option value="container" {{ old('quantity_unit') == 'container' ? 'selected' : '' }}>حاوية
                        </option>
                        <option value="box" {{ old('quantity_unit') == 'box' ? 'selected' : '' }}>علبة</option>
                        <option value="package" {{ old('quantity_unit') == 'package' ? 'selected' : '' }}>طرد</option>
                        <option value="bundle" {{ old('quantity_unit') == 'bundle' ? 'selected' : '' }}>حزمة</option>
                        <option value="pallet" {{ old('quantity_unit') == 'pallet' ? 'selected' : '' }}>منصة</option>
                        <option value="roll" {{ old('quantity_unit') == 'roll' ? 'selected' : '' }}>لفة</option>
                    </select>
                </div>
            </div>

            <!-- Per Item Section (تفاصيل الأصناف) -->
            <div id="per_item_section"
                style="display: none; margin: 20px 0; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <h3 style="margin-top: 0;">تفاصيل الأصناف</h3>
                <div id="items-container">
                    <div class="item-row"
                        style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 10px; align-items: end;">
                        <div>
                            <label>اسم الصنف</label>
                            <input type="text" name="items[0][name]" class="item-name" style="width: 100%;">
                        </div>
                        <div>
                            <label>السعر</label>
                            <input type="number" step="0.01" name="items[0][price]" class="item-price"
                                style="width: 100%;" lang="en">
                        </div>
                        <div>
                            <label>الكمية</label>
                            <input type="number" name="items[0][quantity]" class="item-quantity" style="width: 100%;"
                                lang="en">
                        </div>
                        <div>
                            <label>الوزن</label>
                            <input type="number" step="0.01" name="items[0][weight]" class="item-weight"
                                style="width: 100%;" lang="en">
                        </div>
                        <div>
                            <label>الوزن الإجمالي</label>
                            <input type="number" step="0.01" name="items[0][total_weight]" class="item-total-weight"
                                style="width: 100%;" lang="en" readonly>
                        </div>
                    </div>
                </div>
                <button type="button" id="add-item" class="btn" style="background: #10b981; margin-top: 10px;">إضافة
                    صنف</button>
            </div>

            <!-- Traditional Section (إدخال إجمالي مباشر) -->
            <div id="traditional_section">
                <div class="grid two">
                    <div id="total_weight_field">
                        <label for="total_weight">الوزن الفعلي (كجم)</label>
                        <input id="total_weight" name="total_weight" type="number" step="0.01"
                            value="{{ old('total_weight') }}" required lang="en">
                    </div>
                    <div id="per_item_weight_field" style="display: none;">
                        <label for="weight_per_item">وزن كل صنف (كجم)</label>
                        <input id="weight_per_item" name="weight_per_item" type="number" step="0.01"
                            value="{{ old('weight_per_item') }}" lang="en">
                    </div>
                    <div>
                        <label for="quantity">الكمية الفعلية</label>
                        <input id="quantity" name="quantity" type="number" value="{{ old('quantity') }}" required
                            lang="en">
                    </div>
                </div>
            </div>

            <div class="grid two">
                <div id="pieces_field">
                    <label for="pieces">عدد القطع</label>
                    <input id="pieces" name="pieces" type="number" value="{{ old('pieces') }}" required lang="en">
                </div>
                <div>
                    <label for="gate_name">اسم البوابة</label>
                    <input id="gate_name" name="gate_name" type="text" value="{{ old('gate_name') }}"
                        placeholder="مثال: البوابة الغربية">
                </div>
            </div>

            <div class="grid two">
                <div>
                    <label for="driver_name">اسم السائق</label>
                    <input id="driver_name" name="driver_name" type="text" value="{{ old('driver_name') }}">
                </div>
                <div>
                    <label for="vehicle_number">رقم المركبة</label>
                    <input id="vehicle_number" name="vehicle_number" type="text" value="{{ old('vehicle_number') }}">
                </div>
            </div>

            <label for="notes">ملاحظات</label>
            <textarea id="notes" name="notes" rows="3"
                placeholder="ملاحظات أو وصف الفوارق">{{ old('notes') }}</textarea>

            <button class="btn" type="submit">حفظ بيانات الاستلام</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Force English locale for datetime inputs
            const datetimeInputs = document.querySelectorAll('input[type="datetime-local"]');
            datetimeInputs.forEach(input => {
                input.lang = 'en';
            });

            // Force English locale for number inputs
            const numberInputs = document.querySelectorAll('input[type="number"]');
            numberInputs.forEach(input => {
                input.lang = 'en';
            });

            const form = document.querySelector('form');
            const weightCalculationType = document.getElementById('weight_calculation_type');
            const perItemSection = document.getElementById('per_item_section');
            const traditionalSection = document.getElementById('traditional_section');
            const totalWeightField = document.getElementById('total_weight_field');
            const totalWeightInput = document.getElementById('total_weight');
            const perItemWeightField = document.getElementById('per_item_weight_field');
            const perItemWeightInput = document.getElementById('weight_per_item');
            const quantityInput = document.getElementById('quantity');
            const piecesField = document.getElementById('pieces_field');
            const piecesInput = document.getElementById('pieces');
            const itemsContainer = document.getElementById('items-container');
            const addItemButton = document.getElementById('add-item');

            // Toggle between calculation methods
            function toggleWeightFields() {
                if (weightCalculationType.value === 'per_item') {
                    perItemSection.style.display = 'block';
                    traditionalSection.style.display = 'none';
                    totalWeightField.style.display = 'none';
                    totalWeightInput.removeAttribute('required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                    // In per item mode, traditional quantity is not needed
                    if (quantityInput) {
                        quantityInput.removeAttribute('required');
                    }
                    // In per item mode, pieces count is required
                    piecesInput.setAttribute('required', 'required');
                } else {
                    perItemSection.style.display = 'none';
                    traditionalSection.style.display = 'block';
                    totalWeightField.style.display = 'block';
                    totalWeightInput.setAttribute('required', 'required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                    // In traditional mode, quantity is required
                    if (quantityInput) {
                        quantityInput.setAttribute('required', 'required');
                    }
                    // In traditional mode, pieces count can be optional or required depending on logic, keeping it optional here as per previous logic
                    piecesInput.removeAttribute('required');
                }
            }

            // Calculate total weight for each item
            function calculateTotalWeight() {
                const itemRows = document.querySelectorAll('.item-row');
                itemRows.forEach(row => {
                    const quantityInput = row.querySelector('.item-quantity');
                    const weightInput = row.querySelector('.item-weight');
                    const totalWeightInputItem = row.querySelector('.item-total-weight');

                    if (quantityInput && weightInput && totalWeightInputItem) {
                        const quantity = parseFloat(quantityInput.value) || 0;
                        const weight = parseFloat(weightInput.value) || 0;
                        const totalWeight = quantity * weight;
                        totalWeightInputItem.value = totalWeight.toFixed(2);
                    }
                });
            }

            // Add event listeners to input fields
            function addInputListeners() {
                const quantityInputs = document.querySelectorAll('.item-quantity');
                const weightInputs = document.querySelectorAll('.item-weight');

                quantityInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight);
                    input.addEventListener('input', calculateTotalWeight);
                });

                weightInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight);
                    input.addEventListener('input', calculateTotalWeight);
                });
            }

            // Add new item row
            let itemIndex = 1;
            addItemButton.addEventListener('click', function () {
                const itemRow = document.createElement('div');
                itemRow.className = 'item-row';
                itemRow.style.display = 'grid';
                itemRow.style.gridTemplateColumns = 'repeat(5, 1fr)';
                itemRow.style.gap = '10px';
                itemRow.style.marginBottom = '10px';
                itemRow.style.alignItems = 'end';

                itemRow.innerHTML = `
                    <div>
                        <input type="text" name="items[${itemIndex}][name]" class="item-name" style="width: 100%;">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="items[${itemIndex}][price]" class="item-price" style="width: 100%;" lang="en">
                    </div>
                    <div>
                        <input type="number" name="items[${itemIndex}][quantity]" class="item-quantity" style="width: 100%;" lang="en">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="items[${itemIndex}][weight]" class="item-weight" style="width: 100%;" lang="en">
                    </div>
                    <div style="display:flex;gap:5px;align-items:center;">
                        <input type="number" step="0.01" name="items[${itemIndex}][total_weight]" class="item-total-weight" style="width: 100%;" lang="en" readonly>
                        <button type="button" class="btn remove-item" style="background:#ef4444;padding:8px 12px;min-width:auto;">X</button>
                    </div>
                `;

                itemsContainer.appendChild(itemRow);
                itemIndex++;

                // Add event listeners to new inputs
                addInputListeners();

                // Add remove listener
                itemRow.querySelector('.remove-item').addEventListener('click', function () {
                    itemRow.remove();
                    calculateTotalWeight();
                });
            });

            // Initialize event listeners
            addInputListeners();

            // Handle form submission
            form.addEventListener('submit', function (e) {
                if (weightCalculationType.value === 'per_item') {
                    // Calculate total weight from items
                    calculateTotalWeight();

                    // Remove traditional fields from form data
                    totalWeightInput.removeAttribute('name');
                    perItemWeightInput.removeAttribute('name');
                } else {
                    // Remove per item fields from form data
                    const itemInputs = document.querySelectorAll('input[name^="items["]');
                    itemInputs.forEach(input => {
                        input.removeAttribute('name');
                    });
                }
            });

                    <div>
                        <label for="quantity">الكمية الفعلية</label>
                        <input id="quantity" name="quantity" type="number" value="{{ old('quantity') }}" required
                            lang="en">
                    </div>
                </div>
            </div>

            <div class="grid two">
                <div id="pieces_field">
                    <label for="pieces">عدد القطع</label>
                    <input id="pieces" name="pieces" type="number" value="{{ old('pieces') }}" required lang="en">
                </div>
                <div>
                    <label for="gate_name">اسم البوابة</label>
                    <input id="gate_name" name="gate_name" type="text" value="{{ old('gate_name') }}"
                        placeholder="مثال: البوابة الغربية">
                </div>
            </div>

            <div class="grid two">
                <div>
                    <label for="driver_name">اسم السائق</label>
                    <input id="driver_name" name="driver_name" type="text" value="{{ old('driver_name') }}">
                </div>
                <div>
                    <label for="vehicle_number">رقم المركبة</label>
                    <input id="vehicle_number" name="vehicle_number" type="text" value="{{ old('vehicle_number') }}">
                </div>
            </div>

            <label for="notes">ملاحظات</label>
            <textarea id="notes" name="notes" rows="3"
                placeholder="ملاحظات أو وصف الفوارق">{{ old('notes') }}</textarea>

            <button class="btn" type="submit">حفظ بيانات الاستلام</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Force English locale for datetime inputs
            const datetimeInputs = document.querySelectorAll('input[type="datetime-local"]');
            datetimeInputs.forEach(input => {
                input.lang = 'en';
            });

            // Force English locale for number inputs
            const numberInputs = document.querySelectorAll('input[type="number"]');
            numberInputs.forEach(input => {
                input.lang = 'en';
            });

            const form = document.querySelector('form');
            const weightCalculationType = document.getElementById('weight_calculation_type');
            const perItemSection = document.getElementById('per_item_section');
            const traditionalSection = document.getElementById('traditional_section');
            const totalWeightField = document.getElementById('total_weight_field');
            const totalWeightInput = document.getElementById('total_weight');
            const perItemWeightField = document.getElementById('per_item_weight_field');
            const perItemWeightInput = document.getElementById('weight_per_item');
            const quantityInput = document.getElementById('quantity');
            const piecesField = document.getElementById('pieces_field');
            const piecesInput = document.getElementById('pieces');
            const itemsContainer = document.getElementById('items-container');
            const addItemButton = document.getElementById('add-item');

            // Toggle between calculation methods
            function toggleWeightFields() {
                if (weightCalculationType.value === 'per_item') {
                    perItemSection.style.display = 'block';
                    traditionalSection.style.display = 'none';
                    totalWeightField.style.display = 'none';
                    totalWeightInput.removeAttribute('required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                    // In per item mode, traditional quantity is not needed
                    if (quantityInput) {
                        quantityInput.removeAttribute('required');
                    }
                    // In per item mode, pieces count is required
                    piecesInput.setAttribute('required', 'required');
                } else {
                    perItemSection.style.display = 'none';
                    traditionalSection.style.display = 'block';
                    totalWeightField.style.display = 'block';
                    totalWeightInput.setAttribute('required', 'required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                    // In traditional mode, quantity is required
                    if (quantityInput) {
                        quantityInput.setAttribute('required', 'required');
                    }
                    // In traditional mode, pieces count can be optional or required depending on logic, keeping it optional here as per previous logic
                    piecesInput.removeAttribute('required');
                }
            }

            // Calculate total weight for each item
            function calculateTotalWeight() {
                const itemRows = document.querySelectorAll('.item-row');
                itemRows.forEach(row => {
                    const quantityInput = row.querySelector('.item-quantity');
                    const weightInput = row.querySelector('.item-weight');
                    const totalWeightInputItem = row.querySelector('.item-total-weight');

                    if (quantityInput && weightInput && totalWeightInputItem) {
                        const quantity = parseFloat(quantityInput.value) || 0;
                        const weight = parseFloat(weightInput.value) || 0;
                        const totalWeight = quantity * weight;
                        totalWeightInputItem.value = totalWeight.toFixed(2);
                    }
                });
            }

            // Add event listeners to input fields
            function addInputListeners() {
                const quantityInputs = document.querySelectorAll('.item-quantity');
                const weightInputs = document.querySelectorAll('.item-weight');

                quantityInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight);
                    input.addEventListener('input', calculateTotalWeight);
                });

                weightInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight);
                    input.addEventListener('input', calculateTotalWeight);
                });
            }

            // Add new item row
            let itemIndex = 1;
            addItemButton.addEventListener('click', function () {
                const itemRow = document.createElement('div');
                itemRow.className = 'item-row';
                itemRow.style.display = 'grid';
                itemRow.style.gridTemplateColumns = 'repeat(5, 1fr)';
                itemRow.style.gap = '10px';
                itemRow.style.marginBottom = '10px';
                itemRow.style.alignItems = 'end';

                itemRow.innerHTML = `
                    <div>
                        <input type="text" name="items[${itemIndex}][name]" class="item-name" style="width: 100%;">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="items[${itemIndex}][price]" class="item-price" style="width: 100%;" lang="en">
                    </div>
                    <div>
                        <input type="number" name="items[${itemIndex}][quantity]" class="item-quantity" style="width: 100%;" lang="en">
                    </div>
                    <div>
                        <input type="number" step="0.01" name="items[${itemIndex}][weight]" class="item-weight" style="width: 100%;" lang="en">
                    </div>
                    <div style="display:flex;gap:5px;align-items:center;">
                        <input type="number" step="0.01" name="items[${itemIndex}][total_weight]" class="item-total-weight" style="width: 100%;" lang="en" readonly>
                        <button type="button" class="btn remove-item" style="background:#ef4444;padding:8px 12px;min-width:auto;">X</button>
                    </div>
                `;

                itemsContainer.appendChild(itemRow);
                itemIndex++;

                // Add event listeners to new inputs
                addInputListeners();

                // Add remove listener
                itemRow.querySelector('.remove-item').addEventListener('click', function () {
                    itemRow.remove();
                    calculateTotalWeight();
                });
            });

            // Initialize event listeners
            addInputListeners();

            // Handle form submission
            form.addEventListener('submit', function (e) {
                if (weightCalculationType.value === 'per_item') {
                    // Calculate total weight from items
                    calculateTotalWeight();

                    // Remove traditional fields from form data
                    totalWeightInput.removeAttribute('name');
                    perItemWeightInput.removeAttribute('name');
                } else {
                    // Remove per item fields from form data
                    const itemInputs = document.querySelectorAll('input[name^="items["]');
                    itemInputs.forEach(input => {
                        input.removeAttribute('name');
                    });
                }
            });

            weightCalculationType.addEventListener('change', toggleWeightFields);
            toggleWeightFields(); // Initialize on page load
        });
    </script>

    <div class="grid two">
        <div class="card">
            <h3 style="margin-top:0;">⌛️ شحنات بانتظارك</h3>
            @forelse ($pendingInvoices as $invoice)
                <div style="padding:12px 0;border-bottom:1px solid #e5e7eb;">
                    <div style="font-weight:600;">{{ $invoice->invoice_number }}</div>
                    <div style="font-size:14px;color:#6b7280;">{{ $invoice->supplier_name }}</div>
                    <div style="font-size:13px;color:#94a3b8;">
                        موعد متوقع للوصول:
                        {{ optional($invoice->party1Entry?->expected_arrival_date)->translatedFormat('Y-m-d H:i') ?? '—' }}
                    </div>
                </div>
            @empty
                <p style="color:#6b7280;">لا توجد شحنات معلقة حالياً.</p>
            @endforelse
        </div>

        <div class="card">
            <h3 style="margin-top:0;">✅ أحدث عملياتك</h3>

            <!-- Search Form -->
            <form method="GET" action="{{ route('dashboard.party2') }}" style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="بحث برقم الفاتورة أو اسم المورد..." style="width: 100%;">
                </div>
                <div style="width: 150px;">
                    <select name="status" style="width: 100%;">
                        <option value="all">كل الحالات</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>معلق</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                        <option value="mismatched" {{ request('status') == 'mismatched' ? 'selected' : '' }}>غير متطابق</option>
                    </select>
                </div>
                <button type="submit" class="btn" style="width: auto;">بحث</button>
                @if(request()->has('search') || request()->has('status'))
                    <a href="{{ route('dashboard.party2') }}" class="btn" style="background: #6b7280; width: auto; text-decoration: none; text-align: center; line-height: 40px;">إلغاء</a>
                @endif
            </form>

            @forelse ($recentSubmissions as $invoice)
                <div style="padding:12px 0;border-bottom:1px solid #e5e7eb;">
                    <div style="font-weight:600;">{{ $invoice->invoice_number }}</div>
                    <div style="font-size:14px;color:#6b7280;">
                        الحالة:
                        <span class="badge {{ $invoice->status }}">{{ $invoice->status }}</span>
                    </div>
                    <div style="font-size:13px;color:#94a3b8;">
                        آخر تحديث {{ optional($invoice->updated_at)->translatedFormat('Y-m-d H:i') }}
                    </div>
                </div>
            @empty
                <p style="color:#6b7280;">لا توجد عمليات حديثة خلال الأسبوع الأخير.</p>
            @endforelse
            
            <div style="margin-top:16px;">
                {{ $recentSubmissions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>