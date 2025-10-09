<x-layout>
  <x-slot:judul>{{ $title }}</x-slot:judul>
  

  <div class="overflow-hidden rounded-xl shadow-lg border border-gray-200">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
          <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
          <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Subject</th>
          <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
          <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Address</th>

        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($Teacher as $index => $Teacher)
          <tr class="hover:bg-gray-100 transition-colors duration-200">
            <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ $Teacher->name }}</td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ $Teacher->Subject->Subject }}</td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ $Teacher->phone }}</td>
            <td class="px-6 py-4 text-sm text-gray-700">{{ $Teacher->address }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</x-layout>