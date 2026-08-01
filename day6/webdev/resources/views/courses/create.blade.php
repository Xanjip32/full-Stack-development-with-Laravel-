<x-layout>
  <section>
    <div>
      {{-- card --}}
      <div>
        <span>
          <h2> Create Course</h2>
          <a href="/courses">Go-back</a>
        </span>
      </div>

      <div>
          <form action="/save-course" method="post">
            @csrf

            <label for="name">Name</label>
            <input type="text"  name="name">

            <label for="price">Price</label>
            <input type="text"  name="price">

          <button type="submit">Create Course</button>

          </form>
      </div>
    </div>
  </section>
</x-layout>