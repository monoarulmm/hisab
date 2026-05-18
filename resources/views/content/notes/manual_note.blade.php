@extends('layouts.main')

@section('content')
    <div class="max-w-6xl mx-auto p-4 font-bangla space-y-6" id="note-app">

        {{-- ১. হেডার ও অ্যাকশন বাটন --}}
        <div
            class="flex flex-wrap justify-between items-center bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 gap-4">
            <div>
                <h2 class="text-2xl font-black text-gray-800">Quick Note Pro 📝</h2>
                <p class="text-xs text-gray-500">ইমেজ ছোট-বড় করুন এবং তারিখ অনুযায়ী সেভ রাখুন</p>
            </div>
            <div class="flex gap-2">
                <button onclick="createNewNote()"
                    class="bg-gray-100 text-gray-700 px-5 py-2 rounded-xl font-bold hover:bg-gray-200 transition">
                    + নতুন নোট
                </button>
                <button onclick="saveNote()"
                    class="bg-emerald-600 text-white px-5 py-2 rounded-xl font-bold hover:bg-emerald-700 transition flex items-center gap-2 shadow-lg shadow-emerald-100">
                    <i class="fas fa-save"></i> সেভ করুন
                </button>
                <button onclick="printNote()"
                    class="bg-indigo-600 text-white px-5 py-2 rounded-xl font-bold hover:bg-indigo-700 transition flex items-center gap-2 shadow-lg shadow-indigo-100">
                    <i class="fas fa-print"></i> প্রিন্ট
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            {{-- বাম পাশে নোটের লিস্ট --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white p-5 rounded-[2rem] border border-gray-100 shadow-sm h-[650px] flex flex-col">
                    <h4 class="font-black text-gray-700 text-sm mb-4 uppercase tracking-widest border-b pb-2">নোট লিস্ট 📜
                    </h4>
                    <div id="note-list" class="flex-1 overflow-y-auto space-y-2 pr-2">
                        {{-- লিস্ট এখানে লোড হবে --}}
                    </div>
                </div>
            </div>

            {{-- ডান পাশে মেইন এডিটর --}}
            <div class="lg:col-span-3 space-y-4">
                <input type="text" id="note-title" placeholder="নোটের শিরোনাম লিখুন..."
                    class="w-full bg-white p-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500 font-bold text-lg">

                <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden min-h-[550px]">
                    <div id="editor"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- প্রয়োজনীয় লাইব্রেরি: রিসাইজিং ফিচারের জন্য বিল্ট-ইন স্ক্রিপ্ট ব্যবহার করছি --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let noteEditor;
        let currentNoteId = null;

        // ২. ইমেজকে Base64 এ রূপান্তর এবং রিসাইজিং সাপোর্ট অ্যাডাপ্টার
        class MyUploadAdapter {
            constructor(loader) {
                this.loader = loader;
            }
            upload() {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = () => resolve({
                        default: reader.result
                    });
                    reader.onerror = error => reject(error);
                    reader.readAsDataURL(file);
                }));
            }
        }

        function MyCustomUploadAdapterPlugin(editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader);
            };
        }

        // ৩. এডিটর ইনিশিয়ালাইজেশন (রিসাইজিং অপশনসহ)
        ClassicEditor
            .create(document.querySelector('#editor'), {
                extraPlugins: [MyCustomUploadAdapterPlugin],
                toolbar: {
                    items: [
                        'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                        'imageUpload', 'insertTable', 'blockQuote', 'undo', 'redo'
                    ]
                },
                image: {
                    // ইমেজ রিসাইজ করার অপশনসমূহ
                    resizeUnit: '%',
                    resizeOptions: [{
                            name: 'resizeImage:original',
                            value: null,
                            label: 'Original'
                        },
                        {
                            name: 'resizeImage:25',
                            value: '25',
                            label: '25%'
                        },
                        {
                            name: 'resizeImage:50',
                            value: '50',
                            label: '50%'
                        },
                        {
                            name: 'resizeImage:75',
                            value: '75',
                            label: '75%'
                        }
                    ],
                    toolbar: [
                        'imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|',
                        'resizeImage', '|', 'imageTextAlternative'
                    ]
                }
            })
            .then(editor => {
                noteEditor = editor;
                loadNotesList();
            })
            .catch(error => {
                console.error(error);
            });

        // ৪. নোট সেভ করা (LocalStorage)
        function saveNote() {
            const title = document.getElementById('note-title').value || 'শিরোনামহীন নোট';
            const content = noteEditor.getData();
            const date = new Date().toLocaleString('bn-BD');

            if (!content.trim()) return Swal.fire('ফাঁকা নোট সেভ করা সম্ভব নয়!');

            let notes = JSON.parse(localStorage.getItem('quick_notes_db')) || [];

            if (currentNoteId) {
                const index = notes.findIndex(n => n.id === currentNoteId);
                if (index !== -1) notes[index] = {
                    ...notes[index],
                    title,
                    content,
                    updated_at: date
                };
            } else {
                const newNote = {
                    id: Date.now(),
                    title,
                    content,
                    created_at: date,
                    updated_at: date
                };
                notes.unshift(newNote);
                currentNoteId = newNote.id;
            }

            try {
                localStorage.setItem('quick_notes_db', JSON.stringify(notes));
                loadNotesList();
                Swal.fire({
                    icon: 'success',
                    title: 'সেভ হয়েছে!',
                    timer: 1000,
                    showConfirmButton: false
                });
            } catch (e) {
                Swal.fire('Error!', 'স্টোরেজ ফুল! অপ্রয়োজনীয় ইমেজ ডিলিট করুন।', 'error');
            }
        }

        // ৫. লিস্ট লোড করা
        function loadNotesList() {
            const listContainer = document.getElementById('note-list');
            const notes = JSON.parse(localStorage.getItem('quick_notes_db')) || [];

            listContainer.innerHTML = notes.map(note => `
            <div onclick="openNote(${note.id})" class="p-3 mb-2 rounded-xl border border-gray-50 bg-gray-50/50 hover:bg-white hover:shadow-md cursor-pointer transition group">
                <h5 class="font-bold text-gray-800 text-sm truncate">${note.title}</h5>
                <p class="text-[9px] text-gray-400 mt-1">${note.updated_at}</p>
                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition mt-1">
                    <button onclick="event.stopPropagation(); deleteNote(${note.id})" class="text-rose-500 text-[10px] hover:font-bold">ডিলিট</button>
                </div>
            </div>
        `).join('');
        }

        // ৬. নোট ওপেন করা
        function openNote(id) {
            const notes = JSON.parse(localStorage.getItem('quick_notes_db')) || [];
            const note = notes.find(n => n.id === id);
            if (note) {
                currentNoteId = note.id;
                document.getElementById('note-title').value = note.title;
                noteEditor.setData(note.content);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
        }

        function createNewNote() {
            currentNoteId = null;
            document.getElementById('note-title').value = '';
            noteEditor.setData('');
        }

        function deleteNote(id) {
            Swal.fire({
                title: 'নিশ্চিত?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'হ্যাঁ'
            }).then((result) => {
                if (result.isConfirmed) {
                    let notes = JSON.parse(localStorage.getItem('quick_notes_db')) || [];
                    notes = notes.filter(n => n.id !== id);
                    localStorage.setItem('quick_notes_db', JSON.stringify(notes));
                    if (currentNoteId === id) createNewNote();
                    loadNotesList();
                }
            });
        }

        // ৭. প্রিন্ট ফাংশন
        function printNote() {
            const content = noteEditor.getData();
            const title = document.getElementById('note-title').value || 'Quick Note';
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
            <html>
                <head>
                    <title>${title}</title>
                    <style>
                        body { font-family: 'Arial', sans-serif; padding: 40px; }
                        img { max-width: 100% !important; height: auto !important; }
                    </style>
                </head>
                <body>
                    <h1>${title}</h1>
                    <div>${content}</div>
                    <script>window.onload = function() { window.print(); window.close(); }<\/script>
                </body>
            </html>
        `);
            printWindow.document.close();
        }
    </script>

    <style>
        /* এডিটরের ভেতরে ছবির কোনায় ড্র্যাগ হ্যান্ডেল দেখানোর জন্য */
        .ck-editor__editable img {
            cursor: nwse-resize !important;
        }

        .ck-editor__editable {
            min-height: 500px !important;
            border: none !important;
        }

        .ck-toolbar {
            background: #f9fafb !important;
            border: none !important;
            border-bottom: 1px solid #eee !important;
        }
    </style>
@endsection
