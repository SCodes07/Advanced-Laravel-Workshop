<x-layouts.app title="Students">

    <div class="w-full">

        {{-- Page Heading --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Students
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Manage and view all registered students.
                </p>
            </div>

            <a href="{{ route('students.create') }}"
               class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Create Student
            </a>

        </div>

        {{-- Student Search --}}
        <div class="mb-6">

            <label for="student-search"
                   class="block text-sm font-medium text-slate-700 mb-2">
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full max-w-md border border-slate-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            >

        </div>

        {{-- Student Table --}}
        <div class="overflow-x-auto bg-white rounded-lg border border-slate-200 shadow-sm">

            <table class="w-full min-w-[900px] text-left border-collapse">

                <thead class="bg-slate-100">

                    <tr>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Address</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Date of Birth</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Created</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Updated</th>
                        <th class="px-4 py-3 border-b border-slate-200 text-sm font-semibold text-slate-700 whitespace-nowrap">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>

            </table>

        </div>

        {{-- Student Pagination --}}
        <div id="student-pagination"
             class="flex flex-wrap items-center justify-center gap-4 mt-6">

            <button
                type="button"
                id="student-previous"
                disabled
                class="bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 transition disabled:opacity-50 disabled:cursor-not-allowed">
                Previous
            </button>

            <span id="student-page" class="text-slate-700 font-medium">
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                class="bg-slate-100 text-slate-700 px-4 py-2 rounded-md hover:bg-slate-200 transition disabled:opacity-50 disabled:cursor-not-allowed">
                Next
            </button>

        </div>

    </div>

    {{-- JavaScript --}}
    <script>

        // Pagination state variables
        let currentStudentPage = 1;
        let lastStudentPage = 1;

        // AbortController variable
        let studentController = null;

        // Search debounce timeout
        let studentSearchTimeout = null;


        // Escape HTML
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];
            });
        }


        // Format dates
        function formatStudentDate(value) {

            if (!value) {
                return '—';
            }

            const date = new Date(value);

            if (isNaN(date.getTime())) {
                return '—';
            }

            return date.toLocaleString();
        }


        // Load students using Fetch API
        async function loadStudents(page = 1) {

            const searchInput = document.querySelector("#student-search");
            const tableBody = document.querySelector("#student-table-body");

            // Get search value
            const search = searchInput.value.trim();

            // Abort the previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            try {

                // Build request URL
                const params = new URLSearchParams();

                if (search !== '') {
                    params.append('search', search);
                }

                params.append('page', page);

                const url = `/students/data?${params.toString()}`;

                // Send Fetch request
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: studentController.signal
                });

                // Check response
                if (!response.ok) {
                    throw new Error('Failed to load student data.');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render students
                tableBody.innerHTML = renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Handle cancelled requests separately
                if (error.name === "AbortError") {
                    return;
                }

                // Handle genuine request errors
                console.error('Error loading students:', error);

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="9" class="px-4 py-4 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        // Render students
        function renderStudents(data) {

            let studentTableRows = '';

            if (data.students.length === 0) {

                studentTableRows = `
                    <tr>
                        <td colspan="9" class="px-4 py-4 text-center text-slate-500">
                            No students found.
                        </td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(student.id)}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(student.name)}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700">${escapeHTML(student.email)}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(student.phone)}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700">${escapeHTML(student.address || '—')}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(formatStudentDate(student.date_of_birth))}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(formatStudentDate(student.created_at))}</td>
                        <td class="px-4 py-3 border-b border-slate-200 text-sm text-slate-700 whitespace-nowrap">${escapeHTML(formatStudentDate(student.updated_at))}</td>

                        <td class="px-4 py-3 border-b border-slate-200">

                            <div class="flex items-center gap-3 whitespace-nowrap">

                                <a href="/students/${encodeURIComponent(student.id)}"
                                   class="text-blue-600 hover:text-blue-800 hover:underline">
                                    View
                                </a>

                                <a href="/students/${encodeURIComponent(student.id)}/edit"
                                   class="text-blue-600 hover:text-blue-800 hover:underline">
                                    Edit
                                </a>

                                <form
                                    action="/students/${encodeURIComponent(student.id)}"
                                    method="POST"
                                >
                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="${escapeHTML(document.querySelector('meta[name=csrf-token]')?.content || '')}"
                                    >

                                    <input
                                        type="hidden"
                                        name="_method"
                                        value="DELETE"
                                    >

                                    <button
                                        type="submit"
                                        onclick="return confirm('Are you sure you want to delete this student?')"
                                        class="bg-red-600 text-white px-3 py-1 rounded-md hover:bg-red-700 transition"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>
                `;

            });

            return studentTableRows;
        }


        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton =
                document.querySelector("#student-previous");

            const nextButton =
                document.querySelector("#student-next");

            const pageLabel =
                document.querySelector("#student-page");

            // Disable Previous on first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display current page
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }


        // DOMContentLoaded
        document.addEventListener("DOMContentLoaded", function () {

            // Load first page
            loadStudents(1);


            // Next button event listener
            document
                .querySelector("#student-next")
                .addEventListener("click", function () {

                    if (currentStudentPage < lastStudentPage) {
                        loadStudents(currentStudentPage + 1);
                    }

                });


            // Previous button event listener
            document
                .querySelector("#student-previous")
                .addEventListener("click", function () {

                    if (currentStudentPage > 1) {
                        loadStudents(currentStudentPage - 1);
                    }

                });


            // Debounced student search
            document
                .querySelector("#student-search")
                .addEventListener("input", function () {

                    // Cancel previous timeout
                    clearTimeout(studentSearchTimeout);

                    // Start a new timeout
                    studentSearchTimeout = setTimeout(function () {

                        // Search always starts from page 1
                        loadStudents(1);

                    }, 300);

                });

        });

    </script>

</x-layouts.app>