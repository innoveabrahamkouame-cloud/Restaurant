<x-app-layout>
<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Tableau de bord Admin</h1>
    <h2 class="text-xl mb-4">Dernières commandes</h2>
    <table class="min-w-full bg-white">
        <thead>
            <tr><th>ID</th><th>Client</th><th>Plat</th><th>Adresse</th><th>Statut</th></tr>
        </thead>
        <tbody>
            @foreach ($commandes as $commande)
            <tr>
                <td>{{ $commande->id }}</td>
                <td>{{ $commande->user->name ?? 'Inconnu' }}</td>
                <td>{{ $commande->menu->nom }}</td>
                <td>{{ $commande->adresse_livraison }}</td>
                <td>{{ $commande->statut }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
