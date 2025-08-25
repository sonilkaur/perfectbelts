<thead>
    <tr>
        <th class="font-medium font13">{{ __('common.sr-no') }}</th>
        <th class="font-medium font13 sortable-header" data-column="1">Name @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="2">Address @include('up-down')</th>
        <th class="font-medium font13">Lat/Long </th>
        <th class="font-medium font13 sortable-header" data-column="4">IN/OUT @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="5">Date & Time @include('up-down')</th>
        <th class="font-medium font13">Total Time</th>
        <th class="font-medium font13">{{ __('common.action') }}</th>
    </tr>
</thead>
<tbody class="text-muted font-medium">
    @php
        $startIndex = ($data->currentPage() - 1) * $data->perPage() + 1;
    @endphp
    @forelse($data as $detail)
        <tr>
            <td>{{ $startIndex++ }}</td>
            <td> {{ $detail->name }} </td>
            <td> {{ $detail->address }} </td>
            <td> {{ $detail->latitude . '/' . $detail->longitude }} </td>
            <td> {{ visitType($detail->type) }} </td>
            <td> {{ dateFormat($detail->visit_date, 'd-m-Y') . ' ' . dateFormat($detail->visit_time, 'h:i a') }} </td>
            <td> {{ formatTimeToHoursMinutes($detail->total_time) }} </td>
            <td>
                @if (auth()->user()->hasPermission(3))
                    <a href="{!! route('visits.edit', $detail->id) !!}"><i class="fa fa-edit" title="edit"></i></a>
                @endif
            </td>
        </tr>
    @empty
        <tr class="odd">
            <td valign="top" colspan="8" class="dataTables_empty text-center">{{ __('common.no_records') }}</td>
        </tr>
    @endforelse
    <tr>
        <td class="pagination_footer" colspan="8">
            @include('pagination', ['data' => $data])
        </td>
    </tr>
</tbody>
