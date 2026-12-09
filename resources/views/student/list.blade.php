
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    {{-- Student Table --}}
    <div class="table-scroll">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Date of Birth</th>
                    <th>Created</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
            </tbody>

        </table>

    </div>

    {{-- Student Pagination --}}
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
        >
            Next
        </button>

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
                        <td colspan="9">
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
                        <td colspan="9">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${escapeHTML(student.id)}</td>
                        <td>${escapeHTML(student.name)}</td>
                        <td>${escapeHTML(student.email)}</td>
                        <td>${escapeHTML(student.phone)}</td>
                        <td>${escapeHTML(student.address || '—')}</td>
                        <td>${escapeHTML(formatStudentDate(student.date_of_birth))}</td>
                        <td>${escapeHTML(formatStudentDate(student.created_at))}</td>
                        <td>${escapeHTML(formatStudentDate(student.updated_at))}</td>

                        <td>
                            <a href="/students/${encodeURIComponent(student.id)}">
                                View
                            </a>

                            <a href="/students/${encodeURIComponent(student.id)}/edit">
                                Edit
                            </a>

                            <form
                                action="/students/${encodeURIComponent(student.id)}"
                                method="POST"
                                style="display: inline;"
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
                                >
                                    Delete
                                </button>
                            </form>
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
