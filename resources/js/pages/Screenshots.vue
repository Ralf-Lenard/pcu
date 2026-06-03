<script setup>
import { ref, computed } from 'vue'
import { useForm, router } from '@inertiajs/vue3'

const props = defineProps({
    screenshots: Array,
})

const form = useForm({
    images: [], 
})

const selectedScreenshots = ref([])

// --- Selection Logic ---

const isAllSelected = computed(() => {
    return props.screenshots.length > 0 && selectedScreenshots.value.length === props.screenshots.length
})

const toggleSelectAll = () => {
    if (isAllSelected.value) {
        selectedScreenshots.value = []
    } else {
        selectedScreenshots.value = props.screenshots.map(s => s.id)
    }
}

const toggleSelection = (id) => {
    if (selectedScreenshots.value.includes(id)) {
        selectedScreenshots.value = selectedScreenshots.value.filter(i => i !== id)
    } else {
        selectedScreenshots.value.push(id)
    }
}

// --- Actions ---

const handleFileSelect = (event) => {
    form.images = Array.from(event.target.files)
}

const uploadScreenshots = () => {
    form.post('/screenshots', {
        forceFormData: true,
        onSuccess: () => {
            form.reset()
            document.getElementById('fileInput').value = ""
        },
    })
}

const deleteScreenshot = (id) => {
    if (confirm('Are you sure you want to delete this screenshot?')) {
        router.delete(`/screenshots/${id}`)
    }
}

// FIXED: Bulk Delete Function
// Screenshots.vue

const deleteSelected = () => {
    if (confirm(`Are you sure you want to delete ${selectedScreenshots.value.length} selected items?`)) {
        router.post('/screenshots/bulk-delete', {
            // We use POST to ensure the 'ids' array is sent correctly in the body
            ids: selectedScreenshots.value
        }, {
            onSuccess: () => {
                selectedScreenshots.value = [] 
            },
            onError: (errors) => {
                console.error("Bulk delete failed:", errors)
            }
        })
    }
}

const handleUpdate = (id, event) => {
    const file = event.target.files[0]
    if (file) {
        router.post(`/screenshots/${id}`, {
            _method: 'put',
            image: file,
        }, { forceFormData: true })
    }
}

const printScreenshot = (id) => window.open(`/screenshots/${id}/print`, '_blank')

const printSelected = () => {
    const params = selectedScreenshots.value.map(id => `ids[]=${id}`).join('&')
    window.open(`/screenshots/print/bulk?${params}`, '_blank')
}
</script>

<template>
    <div class="max-w-7xl mx-auto p-6 pb-24">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Screenshot Manager</h1>
                <p class="text-sm text-gray-500">Upload one or more images at once</p>
            </div>

            <form @submit.prevent="uploadScreenshots" class="flex items-center gap-3 bg-white p-2 rounded-xl border shadow-sm">
                <input
                    id="fileInput"
                    type="file"
                    multiple
                    @change="handleFileSelect"
                    class="block w-full text-sm text-gray-500
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-lg file:border-0
                           file:text-sm file:font-semibold
                           file:bg-blue-50 file:text-blue-700
                           hover:file:bg-blue-100"
                />

                <button
                    type="submit"
                    :disabled="form.processing || form.images.length === 0"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium
                           hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition whitespace-nowrap">
                    {{ form.processing ? 'Uploading...' : `Upload (${form.images.length})` }}
                </button>
            </form>
        </div>

        <div v-if="Object.keys(form.errors).length > 0" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
            <ul>
                <li v-for="error in form.errors" :key="error">{{ error }}</li>
            </ul>
        </div>

        <div v-if="screenshots.length" class="flex justify-between items-center mb-6 bg-gray-50 p-4 rounded-xl border border-gray-100">
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 cursor-pointer group">
                    <input 
                        type="checkbox" 
                        :checked="isAllSelected" 
                        @change="toggleSelectAll"
                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                    <span class="text-sm font-semibold text-gray-700 group-hover:text-blue-600">Select All</span>
                </label>
                <span class="text-gray-300">|</span>
                <p class="text-sm text-gray-600">
                    Selected: <b>{{ selectedScreenshots.length }}</b> / {{ screenshots.length }}
                </p>
            </div>
            
            <div class="flex items-center gap-2" v-if="selectedScreenshots.length > 0">
                <button 
                    @click="deleteSelected"
                    class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition flex items-center gap-2 border border-red-100"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Delete Selected
                </button>

                <button 
                    @click="printSelected"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 transition flex items-center gap-2 shadow-sm"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 00-2 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Print PDF
                </button>
            </div>
        </div>

        <div v-if="screenshots.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="screenshot in screenshots"
                 :key="screenshot.id"
                 @click="toggleSelection(screenshot.id)"
                 class="relative bg-white border rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group cursor-pointer"
                 :class="{'ring-2 ring-blue-500 border-transparent': selectedScreenshots.includes(screenshot.id)}">

                <div class="absolute top-3 left-3 z-10" @click.stop>
                    <input
                        type="checkbox"
                        class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                        :checked="selectedScreenshots.includes(screenshot.id)"
                        @change="toggleSelection(screenshot.id)"
                    />
                </div>

                <div class="relative h-48 bg-gray-100 overflow-hidden">
                    <img :src="screenshot.image_url" class="w-full h-full object-cover transition duration-300 group-hover:scale-105" />
                </div>

                <div class="p-4" @click.stop>
                    <p class="font-semibold text-gray-900 truncate">{{ screenshot.original_name }}</p>
                    <div class="flex justify-between text-xs text-gray-500 mt-2">
                        <span>{{ (screenshot.file_size / 1024).toFixed(2) }} KB</span>
                        <span>{{ screenshot.created_at }}</span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <button @click="printScreenshot(screenshot.id)" class="py-2 bg-green-50 text-green-700 rounded-lg text-xs font-bold hover:bg-green-100">Print</button>
                        <label :for="'up-' + screenshot.id" class="text-center py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-xs font-bold cursor-pointer hover:bg-gray-50">
                            Update
                            <input :id="'up-' + screenshot.id" type="file" class="hidden" @change="handleUpdate(screenshot.id, $event)" />
                        </label>
                        <button @click="deleteScreenshot(screenshot.id)" class="py-2 bg-red-50 text-red-600 rounded-lg text-xs font-bold hover:bg-red-100">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>