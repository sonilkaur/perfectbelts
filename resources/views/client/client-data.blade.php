<thead>
    <tr>
        <th class="font-medium font13">{{ __('common.sr-no') }}</th>
        <th class="font-medium font13 sortable-header" data-column="1">{{ __('client.name') }}
            @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="2">{{ __('client.email') }}
            @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="3">{{ __('client.phone') }}
            @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="4"">{{ __('client.status') }}
            @include('up-down')</th>
        <th class="font-medium font13 sortable-header" data-column="4"">{{ __('common.action') }}</th>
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
            <td> {{ $detail->email }} </td>
            <td> {{ $detail->phone }} </td>
            <td> {{ clientStatus($detail->status) }} </td>
            <td>
                @if (auth()->user()->hasPermission(1))
                    <a href="{!! route('users.edit', $detail->id) !!}"><i class="fa fa-edit" title="edit"></i>
                    </a>|
                    <a href="javascript:void(0);" class="__delete" data-url="{{ route('users.drop', $detail->id) }}">
                        <i class="fa fa-trash" title="delete"></i>
                    </a>
                @endif
            </td>
        </tr>
    @empty
        <tr class="odd">
            <td valign="top" colspan="6" class="dataTables_empty text-center">{{ __('common.no_records') }}</td>
        </tr>
    @endforelse
    <tr>
        <td class="pagination_footer" colspan="6">
            @include('pagination', ['data' => $data])
        </td>
    </tr>
</tbody>
