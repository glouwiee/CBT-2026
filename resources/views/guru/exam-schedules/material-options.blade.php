<label>Materi yang Diujikan</label>

<div class="exam-material-options">

    @foreach ($materials as $material)

        <div class="exam-material-item"
            data-level="{{ $material->level_id }}">

            <label>
                <input type="checkbox"
                    name="material_ids[]"
                    value="{{ $material->id }}"
                    @checked(in_array($material->id, $selectedMaterials))>

                {{ $material->title }}
            </label>

        </div>

    @endforeach

    <p id="material-empty">
        Belum ada materi pada level ini.
    </p>

</div>

@error('material_ids')
    <small class="field-error">{{ $message }}</small>
@enderror

<script>
    const levelSelect = document.getElementById('level_id');
    const materialItems = document.querySelectorAll('.exam-material-item');

    function filterMaterials() {
        let total = 0;

        materialItems.forEach(function (item) {
            const checkbox = item.querySelector('input');

            if (item.dataset.level === levelSelect.value) {
                item.hidden = false;
                checkbox.disabled = false;
                total++;
            } else {
                item.hidden = true;
                checkbox.checked = false;
                checkbox.disabled = true;
            }
        });

        document.getElementById('material-empty').hidden = total > 0;
    }

    levelSelect.addEventListener('change', filterMaterials);

    filterMaterials();
</script>