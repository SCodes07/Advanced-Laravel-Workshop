
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Course Search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    {{-- Courses Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    {{-- Course Search JavaScript --}}
    <script>
        // Get search input and table body
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // Debouncing variable
        let searchTimeout;

        // AbortController variable
        let controller = null;

        /**
         * Search courses using Fetch API
         */
        async function searchCourses(search) {

            // Cancel previous request if it exists
            if (controller) {
                controller.abort();
            }

            // Create a new AbortController
            controller = new AbortController();

            // Build URL parameters
            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send GET request to Laravel
                const response = await fetch(
                    `/courses/search?${params.toString()}`,
                    {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json'
                        },
                        signal: controller.signal
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                // Convert response into JSON
                const courses = await response.json();

                // Clear existing table rows
                courseResults.innerHTML = '';

                // Check whether courses exist
                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;

                    return;
                }

                // Display matching courses
                courses.forEach(function(course) {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Log other errors
                console.error('Search error:', error);

                // Display error message
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        /**
         * Build HTML table row
         */
        function buildTableRow(course) {

            // Get CSRF token
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') ?? '';

            return `
                <tr>
                    <td>${course.id}</td>

                    <td>${escapeHTML(course.name)}</td>

                    <td>${course.duration} weeks</td>

                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                    <td>${escapeHTML(course.difficulty)}</td>

                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${course.id}">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit">
                            Edit
                        </a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >

                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit" class="btn">
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>
            `;
        }

        /**
         * Escape HTML characters
         */
        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(character) {

                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                }[character];

            });
        }

        /**
         * Debounced search event
         */
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(function() {

                searchCourses(searchInput.value);

            }, 300);

        });

    </script>

</x-layouts.app>
