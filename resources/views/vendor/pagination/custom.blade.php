@if ($paginator->hasPages())
<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-top: 20px;">
    {{-- Left section: Info --}}
    <div style="font-size: 13px; color: #5a3a2a;">
        <span style="font-weight: 500;">
            Menampilkan
            <span style="color: #2C1A1A; font-weight: 600;">{{ $paginator->firstItem() }}</span>
            sampai
            <span style="color: #2C1A1A; font-weight: 600;">{{ $paginator->lastItem() }}</span>
            dari
            <span style="color: #2C1A1A; font-weight: 600;">{{ $paginator->total() }}</span>
            hasil
        </span>
    </div>

    {{-- Center section: Pagination Links --}}
    <nav style="display: flex; align-items: center; gap: 6px;">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span style="
                display: inline-flex; align-items: center; justify-content: center;
                padding: 8px 12px; border: 1px solid #D0C4BC; border-radius: 6px;
                color: #9a7a6a; background: #FAFAF9; font-size: 13px;
                cursor: not-allowed; opacity: 0.5;
            ">
                <i class="ti ti-chevron-left" style="margin-right: 4px; font-size: 14px;"></i>
                Sebelumnya
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="
                display: inline-flex; align-items: center; justify-content: center;
                padding: 8px 12px; border: 1px solid #D0C4BC; border-radius: 6px;
                color: #4a3a2a; background: #F8F5F0; font-size: 13px;
                text-decoration: none; transition: all 0.15s;
            " onmouseover="this.style.borderColor='#A9845F'; this.style.background='#F0ECE6'; this.style.color='#2C1A1A';" onmouseout="this.style.borderColor='#D0C4BC'; this.style.background='#F8F5F0'; this.style.color='#4a3a2a';">
                <i class="ti ti-chevron-left" style="margin-right: 4px; font-size: 14px;"></i>
                Sebelumnya
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span style="
                    display: inline-flex; align-items: center; justify-content: center;
                    padding: 8px 10px; color: #8a7060; font-size: 12px;
                ">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="
                            display: inline-flex; align-items: center; justify-content: center;
                            padding: 8px 12px; border: 1px solid #C44444; border-radius: 6px;
                            background: #C44444; color: #FFF5F5; font-size: 13px;
                            font-weight: 600; min-width: 36px;
                        ">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="
                            display: inline-flex; align-items: center; justify-content: center;
                            padding: 8px 12px; border: 1px solid #D0C4BC; border-radius: 6px;
                            background: #F8F5F0; color: #4a3a2a; font-size: 13px;
                            text-decoration: none; transition: all 0.15s;
                            min-width: 36px;
                        " onmouseover="this.style.borderColor='#A9845F'; this.style.background='#F0ECE6'; this.style.color='#2C1A1A';" onmouseout="this.style.borderColor='#D0C4BC'; this.style.background='#F8F5F0'; this.style.color='#4a3a2a';">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="
                display: inline-flex; align-items: center; justify-content: center;
                padding: 8px 12px; border: 1px solid #D0C4BC; border-radius: 6px;
                color: #4a3a2a; background: #F8F5F0; font-size: 13px;
                text-decoration: none; transition: all 0.15s;
            " onmouseover="this.style.borderColor='#A9845F'; this.style.background='#F0ECE6'; this.style.color='#2C1A1A';" onmouseout="this.style.borderColor='#D0C4BC'; this.style.background='#F8F5F0'; this.style.color='#4a3a2a';">
                Selanjutnya
                <i class="ti ti-chevron-right" style="margin-left: 4px; font-size: 14px;"></i>
            </a>
        @else
            <span style="
                display: inline-flex; align-items: center; justify-content: center;
                padding: 8px 12px; border: 1px solid #D0C4BC; border-radius: 6px;
                color: #9a7a6a; background: #FAFAF9; font-size: 13px;
                cursor: not-allowed; opacity: 0.5;
            ">
                Selanjutnya
                <i class="ti ti-chevron-right" style="margin-left: 4px; font-size: 14px;"></i>
            </span>
        @endif
    </nav>
</div>
@endif
