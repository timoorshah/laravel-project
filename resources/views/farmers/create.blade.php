
<x-app-layout>
    <div style="max-width:700px; margin:40px auto; padding:30px; background:white;">

        <h2 style="font-size:25px; margin-bottom:25px;">Add New Farmer</h2>

        <form action="{{ route('farmers.store') }}" method="POST">
            @csrf

            <label>Farmer Name</label>
            <input type="text" name="name" required
                style="display:block;width:100%;padding:12px;margin:8px 0 20px;border:1px solid gray;">

            <label>Phone</label>
            <input type="text" name="phone"
                style="display:block;width:100%;padding:12px;margin:8px 0 20px;border:1px solid gray;">

            <label>Email</label>
            <input type="email" name="email"
                style="display:block;width:100%;padding:12px;margin:8px 0 20px;border:1px solid gray;">

            <label>Address</label>
            <textarea name="address"
                style="display:block;width:100%;padding:12px;margin:8px 0 20px;border:1px solid gray;"></textarea>

            <button type="submit"
                style="display:inline-block;background:green;color:white;padding:14px 30px;border:0;border-radius:6px;cursor:pointer;">
                SAVE FARMER
            </button>

            <a href="{{ route('farmers.index') }}"
                style="display:inline-block;background:gray;color:white;padding:14px 30px;margin-left:10px;border-radius:6px;text-decoration:none;">
                BACK
            </a>
        </form>
    </div>
</x-app-layout>
