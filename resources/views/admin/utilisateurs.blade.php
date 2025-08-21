<x-app-layout>
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-4">Liste des utilisateurs</h1>
    <table class="w-full border">
        <thead>
            <tr><th>Nom</th><th>Email</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
