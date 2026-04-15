<script setup>
import { ref, computed, watch, nextTick } from 'vue'
import { Head, useForm, router, usePage } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Pagination from '@/Components/Pagination.vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    students: {
        type: Object,
        required: true,
        default: () => []
    },
    classes: {
        type: Array,
        required: true,
        default: () => []
    },
    statuses: {
        type: Array,
        required: true,
        default: () => []
    }
})

const page = usePage()
const flash = computed(() => page.props.flash ?? {})
const isEditing = ref(false)
const searching = ref('')
const loading = ref(false)
const formSection = ref(null)

const form = useForm({
    id: null,
    regno: null,
    surname: '',
    othernames: '',
    gender: '',
    class_id: '',
    status_id: null
})

const resetForm = () => {
    form.reset()
    form.id = null
    isEditing.value = false
}

const openEdit = (student) => {
    isEditing.value = true

    form.id = student.id
    form.regno = student.regno
    form.surname = student.surname
    form.othernames = student.othernames
    form.gender = student.gender
    form.class_id = student.class_id
    form.status_id = student.status_id

    // scroll to the form section when editing a student record
    nextTick(() => {
        formSection.value.scrollIntoView({ 
            behavior: 'smooth',
            block: 'start',
        })
    })
}

const submit = () => {

    if (isEditing.value) {
        // update existing student record
        form.put(route('students.update', form.id), {
            onSuccess: resetForm
        })
    } else {
        // create new student record
        form.post(route('students.store'), {
            onSuccess: resetForm
        })
    }
}


watch(searching, debounce((value) => {
    loading.value = true;

    router.get(route('students.index'), { search: value }, {
        preserveState: true,
        replace: true,
        onFinish: () => loading.value = false
    })
}, 400))


const deleteStudent = (id) => {
    if(confirm('Are you sure you want to delete this student record?')) {
        router.delete(route('students.destroy', id),{
            preventScroll: true,
        })
    }
}

const statusClasses = {
    Active: 'bg-green-100 text-green-700',
    Inactive: 'bg-gray-100 text-gray-700',
    Dismissed: 'bg-red-100 text-red-700',
    Graduated: 'bg-blue-100 text-blue-700',
}
</script>

<template>
    <div class="p-8 bg-gradient-to-br from-slate-50 to-indigo-50 dark:from-gray-900 dark:to-gray-800">
        <Head title="Student Management" />

        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-2">
            Student Adminstration
        </h2>

        <div v-if="flash.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 mb-3 rounded relative" role="alert">
            <strong class="font-bold">Success!</strong> 
            <span class="block sm:inline">{{ flash.success }}</span>
        </div>
        <div v-if="flash.error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mb-3 rounded relative" role="alert">
            <strong class="font-bold">Error!</strong> 
            <span class="block sm:inline">{{ flash.error }}</span>
        </div>

        <div class="pb-12">
            <div class="max-w-7xl space-y-8">
                <div ref="formSection" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                            {{ isEditing ? `Editing student: ${form.surname} ${form.othernames}` : 'Enroll New Student' }}
                        </h3>

                        <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <InputLabel for="regno" value="Matricule / Reg No" />
                                <TextInput id="regno" type="text" class="mt-1 block w-full" v-model="form.regno" placeholder="AUTO-GENERATED" aria-disabled="true" disabled/>
                                <InputError class="mt-2" :message="form.errors.regno" />
                            </div>

                            <div>
                                <InputLabel for="surname" value="Surname" />
                                <TextInput id="surname" type="text" class="mt-1 block w-full" v-model="form.surname" required />
                                <InputError class="mt-2" :message="form.errors.surname" />
                            </div>

                            <div>
                                <InputLabel for="othernames" value="Other Names" />
                                <TextInput id="othernames" type="text" class="mt-1 block w-full" v-model="form.othernames" required />
                                <InputError class="mt-2" :message="form.errors.othernames" />
                            </div>

                            <div>
                                <InputLabel for="gender" value="Gender" />
                                <select v-model="form.gender" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Select Gender --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.gender" />
                            </div>

                            <div>
                                <InputLabel for="class_id" value="Class/Level" />
                                <select v-model="form.class_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Select Class --</option>
                                    <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.class_id" />
                            </div>

                            <div v-show="isEditing === true">
                                <InputLabel for="status_id" value="Enrollment Status" />
                                <select v-model="form.status_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Select Status --</option>
                                    <option v-for="s in statuses" :key="s.id" :value="s.id">{{ s.name }}</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.status_id" />
                            </div>

                            <div class="md:col-span-3 flex justify-start mt-4">
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    {{ isEditing ? 'Update Student' : 'Enroll Student' }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Enrolled Students</h3>
                            <div class="relative w-full md:w-64">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                </span>
                                <input v-model="searching" type="text" placeholder="Search by name or ID..." class="pl-10 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                            </div>
                        </div>

                        <div v-if="loading" class="text-sm text-gray-500">Searching...</div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase font-semibold">
                                    <tr>
                                        <th class="px-6 py-4">Matricule</th>
                                        <th class="px-6 py-4">Full Name</th>
                                        <th class="px-6 py-4">Class</th>
                                        <th class="px-6 py-4">Status</th>
                                        <th class="px-6 py-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                    <tr v-for="student in students.data" :key="student.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 font-mono text-indigo-600 dark:text-indigo-400">{{ student.regno }}</td>
                                        <td class="px-6 py-4 text-gray-900 dark:text-gray-100 font-medium">
                                            {{ student.full_name || `${student.surname} ${student.othernames}` }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ student.class }}</td> 
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex items-center justify-center w-20 px-2 py-1 rounded-full text-xs font-semibold text-center"
                                                :class="statusClasses[student.status] || 'bg-gray-100 text-gray-700'"
                                            >
                                                {{ student.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center space-x-3">
                                                <button @click="openEdit(student)" class="text-blue-500 hover:text-blue-700 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                </button>
                                                <button @click="deleteStudent(student.id)" class="text-red-500 hover:text-red-700 transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr v-if="students.data.length === 0">
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">No student records found matching your search.</td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- render the pagination bar -->
                            <Pagination :links="students.meta.links" :meta="students.meta" class="mt-6" />
                        </div>
                    </div>
                </div>
    </div>

</template>

<style scoped>
    body {
        background: linear-gradient(to bottom right, #f8fafc, #eef2ff);
    }
</style>
