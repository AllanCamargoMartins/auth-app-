<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Criar Post') }} 
        </h2>
    </x-slot>
 
    <div style="background-color: #000000 !important; padding-top: 3rem; padding-bottom: 3rem;">
        <div style="width: 100% !important; max-width: 90rem !important; margin-left: auto !important; margin-right: auto !important; padding-left: 2rem !important; padding-right: 2rem !important;">
            
            <div style="background-color: #000000 !important; border: 1px solid #374151 !important; border-radius: 0.5rem !important; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important; overflow: hidden !important;">
                <div style="padding: 2rem !important;">
                    
                    <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data" style="display: flex !important; flex-direction: column !important; gap: 1.5rem !important;"> 
                        @csrf 
 
                        <div style="display: flex !important; flex-direction: column !important; gap: 0.5rem !important;">
                            <label for="title" style="color: #ffffff !important; font-weight: 700 !important; font-size: 0.875rem !important; display: block !important;">
                                Título:
                            </label>
                            <input type="text" name="title" id="title" required 
                                   style="width: 100% !important; background-color: #000000 !important; color: #ffffff !important; border: 1px solid #4b5563 !important; border-radius: 0.375rem !important; padding: 0.75rem !important; font-size: 1rem !important; outline: none !important;"> 
                        </div>

                        <div style="display: flex !important; flex-direction: column !important; gap: 0.5rem !important;">
                            <label for="text" style="color: #ffffff !important; font-weight: 700 !important; font-size: 0.875rem !important; display: block !important;">
                                Texto:
                            </label>
                            <textarea name="text" id="text" required rows="6" 
                                      style="width: 100% !important; background-color: #000000 !important; color: #ffffff !important; border: 1px solid #4b5563 !important; border-radius: 0.375rem !important; padding: 0.75rem !important; font-size: 1rem !important; min-height: 150px !important; outline: none !important;"></textarea>
                        </div>

                        <div style="display: flex !important; flex-direction: column !important; gap: 0.5rem !important;">
                            <label for="image" style="color: #ffffff !important; font-weight: 700 !important; font-size: 0.875rem !important; display: block !important;">
                                Imagem do Post:
                            </label>
                            <input type="file" name="image" id="image" accept="image/*" 
                                   style="width: 100% !important; background-color: #000000 !important; color: #ffffff !important; border: 1px solid #4b5563 !important; border-radius: 0.375rem !important; padding: 0.5rem !important; cursor: pointer !important;">
                            <p style="color: #9ca3af !important; font-size: 0.75rem !important; margin: 0 !important;">PNG, JPG, GIF até 2MB</p>
                            
                            <img id="preview" style="display: none; max-height: 16rem; border-radius: 0.5rem; border: 1px solid #374151; margin-top: 1rem;" alt="Preview">
                        </div>

                        <div style="display: flex !important; flex-direction: column !important; gap: 0.5rem !important;">
                            <label for="categorias_id" style="color: #ffffff !important; font-weight: 700 !important; font-size: 0.875rem !important; display: block !important;">
                                Categorias:
                            </label>
                            <select id="categorias_id" name="categorias_id" required 
                                    style="width: 100% !important; background-color: #000000 !important; color: #ffffff !important; border: 1px solid #4b5563 !important; border-radius: 0.375rem !important; padding: 0.75rem !important; font-size: 1rem !important; outline: none !important; -webkit-appearance: listbox !important;">
                                <option value="" style="background-color: #000000 !important; color: #ffffff !important;">Selecione uma categoria</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" style="background-color: #000000 !important; color: #ffffff !important;">
                                        {{ $categoria->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div style="padding-top: 1rem !important; border-top: 1px solid #374151 !important; margin-top: 1rem !important;">
                            <button type="submit" 
                                    style="background-color: #ffffff !important; color: #000000 !important; font-weight: 700 !important; font-size: 0.75rem !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; padding: 0.75rem 1.5rem !important; border-radius: 0.375rem !important; border: none !important; cursor: pointer !important; transition: background-color 0.15s ease-in-out !important;">
                                Salvar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('image');
        const preview = document.getElementById('preview');

        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>