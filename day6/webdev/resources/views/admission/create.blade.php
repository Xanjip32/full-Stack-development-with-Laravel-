<x-layout>
    <section>
        <div>
            {{-- card --}}
            <div>
                <span>
                    <h2> Create Course</h2>
                    <a href="/admission/index">Go-back</a>
                </span>
            </div>

            <div>
                <form action="/save-admission" method="post">
                    @csrf

                    <label for="name">Name</label>
                    <input type="text" name="name">

                    <label for="course_id">Course Name </label>
                    <select name="course_id" id="course_id">
                    @foreach ($courses as $course)
                         <option value="{{ $course->id }}" {{ old('course') == $course->id ? 'selected' : '' }}>{{ $course->name }}, Rs.{{ $course->price }}

                    @endforeach
                    </select>

                    <button type="submit">Enroll Now</button>

                </form>
            </div>
        </div>
    </section>
</x-layout>
