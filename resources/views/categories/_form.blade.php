  <form action="{{ $action }}" method="POST" class="flex flex-col gap-lg" id="categoryForm">
      @csrf
      @method($method)
      <!-- Category Name -->
      <section class="flex flex-col gap-sm">
          <label class="font-label-sm text-label-sm uppercase tracking-wider text-outline" for="categoryName">Category
              Name</label>
          <input name="name" id="categoryName" value="{{ old('name', $category->name) }}"
              class="w-full border-b-2 border-outline-variant bg-transparent py-sm text-headline-md focus:border-primary"
              placeholder="e.g. Work" required>
      </section>
      <!-- Description -->
      <section class="flex flex-col gap-sm">
          <label class="font-label-sm text-label-sm uppercase tracking-wider text-outline"
              for="categoryDesc">Description</label>
          <textarea name="description" rows="3"
              class="w-full p-md rounded-lg bg-surface-container-low focus:ring-1 focus:ring-primary resize-none"
              placeholder="Optional description...">{{ old('description', $category->description ?? '') }}</textarea>
      </section>
      <!-- Grid Layout for Selectors -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-lg align-content-stretch">
          <!-- Icon Selector -->
          <div class="mb-lg">
              <label class="text-label-sm uppercase text-outline">Icon</label>

              <input type="hidden" name="icon" id="selectedIcon" value="{{ old('icon', $category->icon) }}">

              <div id="iconGrid" class="grid grid-cols-4 gap-sm p-sm bg-surface-container-low rounded-xl">

                  @foreach (\App\Enums\CategoryIcon::cases() as $icon)
                      <button type="button"
                          class="icon-btn flex items-center justify-center w-12 h-12 rounded-lg transition
        {{ old('icon', $category->icon?->value) === $icon->value ? 'ring-2 ring-primary bg-surface-container-lowest text-primary' : 'hover:bg-surface-container-high text-gray-600' }}"
                          data-icon="{{ $icon->value }}">

                          <span class="material-symbols-outlined">
                              {{ $icon->value }}
                          </span>
                      </button>
                  @endforeach

              </div>
          </div>
          <!-- Color Picker -->
          <div class="mb-lg">
              <label class="text-label-sm uppercase text-outline">Color</label>

              <input type="hidden" name="color" id="selectedColor" value="{{ old('color', $category->color) }}">

              <div id="colorGrid"
                  class="flex flex-wrap gap-sm p-md bg-surface-container-low rounded-xl h-[calc(100%-24px)]">


                  <div id="colorGrid" class="flex flex-wrap gap-sm">
                      @foreach (\App\Enums\CategoryColor::cases() as $color)
                          <button type="button"
                              class="color-btn w-8 h-8 rounded-full  transition-all duration-200 hover:scale-110
        {{ old('color', $category->color?->value) === $color->value ? 'ring-2 scale-110 border-[6px] border-[#ffffff]' : '' }}"
                              data-color="{{ $color->value }}" style="background-color: {{ $color->value }}; ">
                          </button>
                      @endforeach
                  </div>

              </div>
          </div>
      </div>
      <!-- Form Actions -->
      <div class="flex flex-col sm:flex-row items-center gap-md pt-md justify-end -mt-12">
          <button type="submit"
              class="bg-primary text-on-primary p-md rounded-full font-bold hover:opacity-90 transition">
              {{ isset($category->uuid) ? 'Edit Category' : 'Create Category' }}
          </button>
      </div>
  </form>

  <x-slot:script>
      <script>
          document.addEventListener("DOMContentLoaded", () => {

              const iconButtons = document.querySelectorAll(".icon-btn");
              const iconInput = document.getElementById("selectedIcon");

              const colorButtons = document.querySelectorAll(".color-btn");
              const colorInput = document.getElementById("selectedColor");

              // ================= ICON SELECT =================
              iconButtons.forEach(btn => {
                  btn.addEventListener("click", () => {

                      iconButtons.forEach(b => {
                          b.classList.remove("ring-2", "ring-primary",
                              "bg-surface-container-lowest", "text-primary");
                      });

                      btn.classList.add("ring-2", "ring-primary", "bg-surface-container-lowest",
                          "text-primary");

                      iconInput.value = btn.dataset.icon;
                  });
              });

              // ================= COLOR SELECT =================
              colorButtons.forEach(btn => {
                  btn.addEventListener("click", () => {

                      colorButtons.forEach(b => {
                          b.classList.remove("ring-2", "scale-110", 'border-[6px]',
                              'border-[#ffffff]');
                      });

                      btn.classList.add("ring-2", "scale-110", 'border-[6px]', 'border-[#ffffff]');

                      colorInput.value = btn.dataset.color;
                  });
              });

          });
      </script>
  </x-slot:script>
