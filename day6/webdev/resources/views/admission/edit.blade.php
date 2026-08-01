<x-layout>
  <section>
    <div>
      {{-- card --}}
      <div>
        <span>
          <h2> update Course</h2>
          <a href="/admission/index">Go-back</a>
        </span>
      </div>

      <div>
          <form action="/admission/update/{{ $course->id }}" method="post">
            @csrf
            @method('put')

            <label for="name">Name</label>
            <input type="text" name="name" value="{{$course->name}}">

            <label for="course_name">Course name</label>
            <select name="course_name" id="course_name"></select>

          <button type="submit">update course</button>

          </form>
      </div>
    </div>
  </section>
</x-layout>