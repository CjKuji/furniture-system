<!-- resources/views/inquiries/create-modal.blade.php -->
<div x-data="inquiryModal()" 
     x-init="init()"
     @new-inquiry.window="openModal">
    
    <!-- Modal Background -->
    <div x-show="open" 
         class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-40"
         style="display: none;"
         @click="open = false">
    </div>

    <!-- Modal Panel -->
    <div x-show="open" 
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4">
        
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" 
                 @click.stop>
                
                <!-- Header -->
                <div class="flex justify-between items-center p-6 border-b">
                    <h2 class="text-2xl font-bold text-gray-900">New Furniture Inquiry</h2>
                    <button @click="open = false" class="text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <div class="p-6 space-y-6">
                    <!-- Step 1: Image Upload (Primary) -->
                    <div class="bg-blue-50 p-4 rounded-lg mb-4">
                        <h3 class="text-lg font-semibold text-blue-900 mb-2 flex items-center">
                            <span class="bg-blue-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-2">1</span>
                            Upload Reference Image
                        </h3>
                        <p class="text-sm text-blue-700 mb-3">Upload a photo of the furniture you want - AI will identify it automatically</p>
                        
                        <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-blue-300 border-dashed rounded-lg hover:border-blue-500 transition-colors bg-white">
                            <div class="space-y-2 text-center">
                                <template x-if="!form.image_preview">
                                    <div>
                                        <svg class="mx-auto h-12 w-12 text-blue-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H8a4 4 0 01-4-4V12a4 4 0 014-4h12m20 0v8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600">
                                            <label for="image-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                                <span>Upload a photo</span>
                                                <input id="image-upload" 
                                                       type="file" 
                                                       @change="handleImageUpload"
                                                       accept="image/*"
                                                       class="sr-only">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                                    </div>
                                </template>
                                
                                <!-- Image Preview with AI Status -->
                                <template x-if="form.image_preview">
                                    <div class="relative">
                                        <img :src="form.image_preview" class="max-h-48 mx-auto rounded-lg shadow-lg">
                                        <button @click="clearImage" 
                                                type="button"
                                                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                        
                                        <!-- AI Detection Status -->
                                        <div x-show="form.ai_detecting" class="mt-2 text-sm text-blue-600">
                                            🔍 AI is identifying your furniture...
                                        </div>
                                        <div x-show="form.ai_detected" class="mt-2 text-sm text-green-600">
                                            ✅ AI detected: <span class="font-semibold" x-text="form.ai_detected_type"></span>
                                        </div>
                                        <div x-show="form.ai_error" class="mt-2 text-sm text-red-600">
                                            ❌ Couldn't identify. Please select manually.
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Furniture Type (AI or Manual) -->
                    <div x-show="form.image_preview" class="border-t pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <span class="bg-gray-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-2">2</span>
                            Furniture Type
                        </h3>
                        
                        <!-- AI Detected (Read-only) -->
                        <div x-show="form.ai_detected" class="mb-4 p-3 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-800">
                                <span class="font-bold">AI identified:</span> 
                                <span x-text="form.ai_detected_type" class="capitalize"></span>
                            </p>
                            <button @click="form.ai_detected = false; form.furniture_type = ''" 
                                    type="button"
                                    class="text-xs text-green-700 hover:text-green-900 underline mt-1">
                                Not correct? Select manually
                            </button>
                        </div>
                        
                        <!-- Manual Selection (shown if no AI or user overrides) -->
                        <div x-show="!form.ai_detected">
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @php
                                    $furnitureTypes = ['Chair', 'Table', 'Sofa', 'Bed', 'Cabinet', 'Desk', 'Bookshelf', 'Other'];
                                @endphp
                                @foreach($furnitureTypes as $type)
                                <label class="relative">
                                    <input type="radio" 
                                           x-model="form.furniture_type" 
                                           value="{{ strtolower($type) }}"
                                           class="peer sr-only">
                                    <div class="p-3 text-center border rounded-lg cursor-pointer transition-all
                                                peer-checked:bg-blue-50 peer-checked:border-blue-500 peer-checked:text-blue-700
                                                hover:bg-gray-50 border-gray-200">
                                        <span class="text-sm font-medium">{{ $type }}</span>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            <template x-if="form.furniture_type === 'other'">
                                <div class="mt-2">
                                    <input type="text" 
                                           x-model="form.custom_type"
                                           placeholder="Please specify"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Step 3: Size (Optional but good to have) -->
                    <div x-show="form.image_preview" class="border-t pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <span class="bg-gray-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-2">3</span>
                            Dimensions (Optional)
                        </h3>
                        <p class="text-sm text-gray-500 mb-3">If you know the exact dimensions, enter them below</p>
                        
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Width (cm)</label>
                                <input type="number" 
                                       x-model="form.width"
                                       min="1"
                                       placeholder="e.g. 120"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Height (cm)</label>
                                <input type="number" 
                                       x-model="form.height"
                                       min="1"
                                       placeholder="e.g. 75"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Depth (cm)</label>
                                <input type="number" 
                                       x-model="form.depth"
                                       min="1"
                                       placeholder="e.g. 60"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Material -->
                    <div x-show="form.image_preview" class="border-t pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <span class="bg-gray-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-2">4</span>
                            Material <span class="text-red-500">*</span>
                        </h3>
                        <select x-model="form.material"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select material</option>
                            <option value="wood">Wood</option>
                            <option value="metal">Metal</option>
                            <option value="glass">Glass</option>
                            <option value="plastic">Plastic</option>
                            <option value="leather">Leather</option>
                            <option value="fabric">Fabric</option>
                            <option value="marble">Marble</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Step 5: Color -->
                    <div x-show="form.image_preview" class="border-t pt-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center">
                            <span class="bg-gray-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm mr-2">5</span>
                            Color <span class="text-red-500">*</span>
                        </h3>
                        <div class="flex items-center space-x-4">
                            <input type="color" 
                                   x-model="form.color"
                                   class="h-10 w-20 rounded border border-gray-300 cursor-pointer">
                            <input type="text" 
                                   x-model="form.color"
                                   placeholder="#000000"
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div x-show="form.image_preview" class="border-t pt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Additional Notes (Optional)
                        </label>
                        <textarea x-model="form.notes"
                                  rows="3"
                                  placeholder="Any specific requirements or details you'd like to add..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                </div>

                <!-- Footer -->
<div class="flex justify-end space-x-3 px-6 py-4 bg-gray-50 border-t">
    <button @click="open = false"
            type="button"
            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
        Cancel
    </button>
    
    <!-- Preview in 3D Button -->
    <button @click="previewIn3D"
            :disabled="!canPreview"
            :class="{'opacity-50 cursor-not-allowed': !canPreview}"
            type="button"
            class="px-4 py-2 bg-purple-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-purple-700">
        <span class="flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
            </svg>
            Preview in 3D
        </span>
    </button>
    
    <button @click="submitInquiry"
            :disabled="!canSubmit || submitting"
            :class="{'opacity-50 cursor-not-allowed': !canSubmit || submitting}"
            type="button"
            class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">
        <span x-show="!submitting">Submit Inquiry</span>
        <span x-show="submitting" class="flex items-center">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Submitting...
        </span>
    </button>
</div>
            </div>
        </div>
    </div>
</div>

<script>
function inquiryModal() {
    return {
        open: false,
        submitting: false, 
        showSuccessNotification: false, 
        form: {
            image: null,
            image_preview: null,
            ai_detecting: false,
            ai_detected: false,
            ai_detected_type: '',
            ai_error: false,
            furniture_type: '',
            custom_type: '',
            material: '',
            width: '',
            height: '',
            depth: '',
            color: '#000000',
            notes: ''
        },
        
        init() {
            window.addEventListener('open-inquiry-modal', () => {
                this.open = true;
            });
        },
        
        get canSubmit() {
            // Must have image and required fields
            return this.form.image_preview && 
                   (this.form.ai_detected || this.form.furniture_type) &&
                   this.form.material &&
                   this.form.color;
        },
        
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.form.image = file;
                this.form.ai_detecting = true;
                this.form.ai_detected = false;
                this.form.ai_error = false;
                
                // Create preview
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.form.image_preview = e.target.result;
                    
                    // Simulate AI detection (replace with actual API call)
                    this.simulateAIDetection();
                };
                reader.readAsDataURL(file);
            }
        },
        
        simulateAIDetection() {
            // This is just a demo - replace with actual AI API call
            setTimeout(() => {
                // Randomly detect a furniture type for demo
                const types = ['chair', 'table', 'sofa', 'bed', 'cabinet'];
                const randomType = types[Math.floor(Math.random() * types.length)];
                
                this.form.ai_detecting = false;
                this.form.ai_detected = true;
                this.form.ai_detected_type = randomType;
                this.form.furniture_type = randomType;
            }, 2000);
        },
        
        clearImage() {
            this.form.image = null;
            this.form.image_preview = null;
            this.form.ai_detecting = false;
            this.form.ai_detected = false;
            this.form.ai_detected_type = '';
            this.form.ai_error = false;
            this.form.furniture_type = '';
            document.getElementById('image-upload').value = '';
        },
        
       submitInquiry() {
    if (!this.canSubmit) {
        alert('Please fill in all required fields');
        return;
    }
    
    this.submitting = true;
    
    const formData = new FormData();
    formData.append('furniture_type', this.form.furniture_type);
    formData.append('custom_type', this.form.custom_type || '');
    formData.append('material', this.form.material);
    formData.append('width', this.form.width || '');
    formData.append('height', this.form.height || '');
    formData.append('depth', this.form.depth || '');
    formData.append('color', this.form.color);
    formData.append('notes', this.form.notes || '');
    
    if (this.form.image_preview) {
        formData.append('image', this.form.image_preview);
    }
    
    fetch('/inquiries', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            this.open = false;
            this.resetForm();
            
            // Trigger dashboard notification
            window.dispatchEvent(new CustomEvent('show-notification', { 
                detail: { message: 'Inquiry submitted successfully!' } 
            }));
            
            // Reload to show new inquiry
            setTimeout(() => window.location.reload(), 1500);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to submit inquiry. Please try again.');
    })
    .finally(() => {
        this.submitting = false;
    });
},
        get canPreview() {
    // Preview requires at least furniture type, material, and color
    return (this.form.ai_detected || this.form.furniture_type) &&
           this.form.material &&
           this.form.color;
},

previewIn3D() {
    if (!this.canPreview) {
        alert('Please select furniture type, material, and color first');
        return;
    }
    
    // Get the furniture type (use AI detected if available)
    const furnitureType = this.form.ai_detected ? this.form.ai_detected_type : this.form.furniture_type;
    
    // Build URL parameters
    const params = new URLSearchParams({
        type: furnitureType,
        material: this.form.material,
        color: this.form.color.replace('#', ''),
        width: this.form.width || '80',
        height: this.form.height || '90',
        depth: this.form.depth || '70',
        notes: this.form.notes || ''
    });
    
    // Open 3D viewer in a new tab
    window.open(`/view-3d/preview?${params.toString()}`, '_blank');
},

        resetForm() {
    this.form = {
        image: null,
        image_preview: null,
        ai_detecting: false,
        ai_detected: false,
        ai_detected_type: '',
        ai_error: false,
        furniture_type: '',
        custom_type: '',
        material: '',
        width: '',
        height: '',
        depth: '',
        color: '#000000',
        notes: ''
    };
    
    // Safely clear file input - check if it exists first
    const fileInput = document.getElementById('image-upload');
    if (fileInput) {
        fileInput.value = '';
    }
}
    }
}
</script>