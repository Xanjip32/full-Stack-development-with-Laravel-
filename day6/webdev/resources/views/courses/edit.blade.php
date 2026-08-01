<x-layout>
  <section>
    <div>
      {{-- card --}}
      <div>
        <span>
          <h2> update Course</h2>
          <a href="/courses">Go-back</a>
        </span>
      </div>

      <div>
          <form action="/courses/update/{{ $course->id }}" method="post">
            @csrf
            @method('put')

            <label for="name">Name</label>
            <input type="text" name="name" value="{{$course->name}}">

            <label for="price">Price</label>
            <input type="text"  name="price" value="{{$course->price}}">

          <button type="submit">update course</button>

          </form>
      </div>
    </div>
  </section>
</x-layout>