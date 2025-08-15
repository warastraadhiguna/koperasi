<div class="bg-gray-100 p-4 rounded-md mb-4">
      <h2 class="text-lg font-semibold text-gray-700 mb-2">Category</h2>
            <div class="bg-white p-4 rounded-lg shadow">
      <table class="w-full">
            <tbody>
                  <tr>
                        <td class="font-medium text-gray-700 py-2" width="10%">Nama</td>
                        <td class="text-gray-900 py-2">:</td>
                        <td class="text-gray-900 py-2">{{ $category->name ?? 'Tidak ada data' }}</td>
                  </tr>
                  <tr>
                        <td class="font-medium text-gray-700  py-2">Keterangan</td>
                        <td class="text-gray-900 py-2">:</td>
                        <td class="text-gray-900 py-2">{{ $category->note ?? 'Tidak ada data' }}</td>
                  </tr>                  
            </tbody>
      </table>
      </div>
</div>