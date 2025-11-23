<x-app-layout title="لوحة الطرف الأول">
    <div class="card">
        <h2 style="margin-top:0;">📝 إنشاء فاتورة جديدة</h2>
        <form method="POST" action="{{ route('dashboard.party1.invoices.store') }}">
            @csrf
            <div class="grid two">
                <div>
                    <label for="invoice_number">رقم الفاتورة</label>
                    <input id="invoice_number" name="invoice_number" type="text" value="{{ old('invoice_number') }}"
                        required>
                </div>
                <div>
                    <label for="supplier_name">اسم المورد</label>
                    <input id="supplier_name" name="supplier_name" type="text" value="{{ old('supplier_name') }}"
                        required>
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

            <!-- Per Item Section -->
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

            <!-- Traditional Section -->
            <div id="traditional_section">
                <div class="grid two">
                    <div id="total_weight_field">
                        <label for="total_weight">الوزن الإجمالي (كجم)</label>
                        <input id="total_weight" name="total_weight" type="number" step="0.01"
                            value="{{ old('total_weight') }}" required lang="en">
                    </div>
                    <div id="per_item_weight_field" style="display: none;">
                        <label for="weight_per_item">وزن كل صنف (كجم)</label>
                        <input id="weight_per_item" name="weight_per_item" type="number" step="0.01"
                            value="{{ old('weight_per_item') }}" lang="en">
                    </div>
                    <div>
                        <label for="quantity">الكمية</label>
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
                    <label for="warehouse_location">موقع التخزين / الساحة</label>
                    <input id="warehouse_location" name="warehouse_location" type="text"
                        value="{{ old('warehouse_location') }}">
                </div>
            </div>

            <div class="grid two">
                <div>
                    <label for="shipment_date">تاريخ إنشاء الشحنة</label>
                    <input id="shipment_date" name="shipment_date" type="datetime-local"
                        value="{{ old('shipment_date') ? \Carbon\Carbon::parse(old('shipment_date'))->format('Y-m-d\TH:i') : '' }}"
                        required>
                </div>
                <div>
                    <label for="expected_arrival_date">الموعد المتوقع للوصول</label>
                    <input id="expected_arrival_date" name="expected_arrival_date" type="datetime-local"
                        value="{{ old('expected_arrival_date') ? \Carbon\Carbon::parse(old('expected_arrival_date'))->format('Y-m-d\TH:i') : '' }}"
                        required>
                </div>
            </div>

            <label for="notes">ملاحظات</label>
            <textarea id="notes" name="notes" rows="3" placeholder="ملاحظات اختيارية">{{ old('notes') }}</textarea>

            <button class="btn" type="submit">حفظ الفاتورة وتوجيهها للطرف الثاني</button>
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
            const piecesField = document.getElementById('pieces_field');
            const piecesInput = document.getElementById('pieces');
            const itemsContainer = document.getElementById('items-container');
            const addItemButton = document.getElementById('add-item');

            // Toggle between calculation methods
            function toggleCalculationMethod() {
                if (weightCalculationType.value === 'per_item') {
                    perItemSection.style.display = 'block';
                    traditionalSection.style.display = 'none';
                    totalWeightField.style.display = 'none';
                    totalWeightInput.removeAttribute('required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                } else {
                    perItemSection.style.display = 'none';
                    traditionalSection.style.display = 'block';
                    totalWeightField.style.display = 'block';
                    totalWeightInput.setAttribute('required', 'required');
                    perItemWeightField.style.display = 'none';
                    perItemWeightInput.removeAttribute('required');
                }
            }

            // Calculate total weight for each item
            function calculateTotalWeight() {
                const itemRows = document.querySelectorAll('.item-row');
                itemRows.forEach(row => {
                    const quantityInput = row.querySelector('.item-quantity');
                    const weightInput = row.querySelector('.item-weight');
                    const totalWeightInput = row.querySelector('.item-total-weight');

                    if (quantityInput && weightInput && totalWeightInput) {
                        const quantity = parseFloat(quantityInput.value) || 0;
                        const weight = parseFloat(weightInput.value) || 0;
                        const totalWeight = quantity * weight;
                        totalWeightInput.value = totalWeight.toFixed(2);
                    }
                });
            }

            // Add event listeners to input fields
            function addInputListeners() {
                const quantityInputs = document.querySelectorAll('.item-quantity');
                const weightInputs = document.querySelectorAll('.item-weight');

                quantityInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight); // Prevent duplicates
                    input.addEventListener('input', calculateTotalWeight);
                });

                weightInputs.forEach(input => {
                    input.removeEventListener('input', calculateTotalWeight); // Prevent duplicates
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
                        </div >
                    </div >
                </div >
                        <button type="button" id="add-item" class="btn" style="background: #10b981; margin-top: 10px;">إضافة
                            صنف</button>
            </div >

            <!-- Traditional Section -->
            <div id="traditional_section">
                <div class="grid two">
                    <div id="total_weight_field">
                        <label for="total_weight">الوزن الإجمالي (كجم)</label>
                        <input id="total_weight" name="total_weight" type="number" step="0.01"
                            value="{{ old('total_weight') }}" required lang="en">
                    </div>
                    <div id="per_item_weight_field" style="display: none;">
                        <label for="weight_per_item">وزن كل صنف (كجم)</label>
                        <input id="weight_per_item" name="weight_per_item" type="number" step="0.01"
                            value="{{ old('weight_per_item') }}" lang="en">
                    </div>
                    <div>
                        <label for="quantity">الكمية</label>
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
                    <label for="warehouse_location">موقع التخزين / الساحة</label>
                    <input id="warehouse_location" name="warehouse_location" type="text"
                        value="{{ old('warehouse_location') }}">
                </div>
            </div>

            <div class="grid two">
                <div>
                    <label for="shipment_date">تاريخ إنشاء الشحنة</label>
                    <input id="shipment_date" name="shipment_date" type="datetime-local"
                        value="{{ old('shipment_date') ? \Carbon\Carbon::parse(old('shipment_date'))->format('Y-m-d\TH:i') : '' }}"
                        required>
                </div>
                <div>
                    <label for="expected_arrival_date">الموعد المتوقع للوصول</label>
                    <input id="expected_arrival_date" name="expected_arrival_date" type="datetime-local"
                        value="{{ old('expected_arrival_date') ? \Carbon\Carbon::parse(old('expected_arrival_date'))->format('Y-m-d\TH:i') : '' }}"
                        required>
                </div>
            </div>

            <label for="notes">ملاحظات</label>
            <textarea id="notes" name="notes" rows="3" placeholder="ملاحظات اختيارية">{{ old('notes') }}</textarea>

            <button class="btn" type="submit">حفظ الفاتورة وتوجيهها للطرف الثاني</button>
        </form >
    </div >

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
                            const piecesField = document.getElementById('pieces_field');
                            const piecesInput = document.getElementById('pieces');
                            const itemsContainer = document.getElementById('items-container');
                            const addItemButton = document.getElementById('add-item');

                            // Toggle between calculation methods
                            function toggleCalculationMethod() {
                if (weightCalculationType.value === 'per_item') {
                                perItemSection.style.display = 'block';
                            traditionalSection.style.display = 'none';
                            totalWeightField.style.display = 'none';
                            totalWeightInput.removeAttribute('required');
                            perItemWeightField.style.display = 'none';
                            perItemWeightInput.removeAttribute('required');
                } else {
                                perItemSection.style.display = 'none';
                            traditionalSection.style.display = 'block';
                            totalWeightField.style.display = 'block';
                            totalWeightInput.setAttribute('required', 'required');
                            perItemWeightField.style.display = 'none';
                            perItemWeightInput.removeAttribute('required');
                }
            }

                            // Calculate total weight for each item
                            function calculateTotalWeight() {
                const itemRows = document.querySelectorAll('.item-row');
                itemRows.forEach(row => {
                    const quantityInput = row.querySelector('.item-quantity');
                            const weightInput = row.querySelector('.item-weight');
                            const totalWeightInput = row.querySelector('.item-total-weight');

                            if (quantityInput && weightInput && totalWeightInput) {
                        const quantity = parseFloat(quantityInput.value) || 0;
                            const weight = parseFloat(weightInput.value) || 0;
                            const totalWeight = quantity * weight;
                            totalWeightInput.value = totalWeight.toFixed(2);
                    }
                });
            }

                            // Add event listeners to input fields
                            function addInputListeners() {
                const quantityInputs = document.querySelectorAll('.item-quantity');
                            const weightInputs = document.querySelectorAll('.item-weight');

                quantityInputs.forEach(input => {
                                input.removeEventListener('input', calculateTotalWeight); // Prevent duplicates
                            input.addEventListener('input', calculateTotalWeight);
                });

                weightInputs.forEach(input => {
                                input.removeEventListener('input', calculateTotalWeight); // Prevent duplicates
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

            weightCalculationType.addEventListener('change', toggleCalculationMethod);
        });
    </script>

    <div class="card" style="margin-top: 20px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
            <h3 style="margin:0;">📋 الفواتير الأخيرة</h3>
            <form action="{{ route('dashboard.party1') }}" method="GET" style="display:flex;gap:10px;">
                <input type="text" name="search" placeholder="بحث برقم الفاتورة..." value="{{ request('search') }}"
                    style="padding:5px;border:1px solid #ccc;border-radius:4px;">
                <select name="status" style="padding:5px;border:1px solid #ccc;border-radius:4px;">
                    <option value="">الكل</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتملة</option>
                    <option value="mismatched" {{ request('status') == 'mismatched' ? 'selected' : '' }}>غير متطابقة
                    </option>
                </select>
                <button type="submit" class="btn" style="padding:5px 10px;">بحث</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>رقم الفاتورة</th>
                    <th>المورد</th>
                    <th>الحالة</th>
                    <th>الملاحظات</th>
                    <th>آخر تحديث</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->supplier_name }}</td>
                        <td>
                            <span class="badge {{ $invoice->status }}">{{ $invoice->status }}</span>
                        </td>
                        <td>{{ $invoice->comparison?->discrepancies ?? '—' }}</td>
                        <td>{{ optional($invoice->updated_at)->translatedFormat('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">لم يتم إنشاء فواتير بعد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $invoices->links() }}
    </div>
</x-app-layout>