@props([
    'url',
    'title',
    'label' => 'Bagikan',
])
@php
    $whatsappShareText = $title . ' — ' . $url;
    $waShareHref = 'https://wa.me/?text=' . rawurlencode($whatsappShareText);
    $fbShareHref = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($url);
    $xShareHref = 'https://x.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . rawurlencode($title);
    $linkedinShareHref = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($url);
@endphp
<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-3']) }}
     x-data="{
        copied: false,
        copyLink() {
            const url = {{ \Illuminate\Support\Js::from($url) }};
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2500);
                });
            } else {
                const input = document.createElement('input');
                input.value = url;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                this.copied = true;
                setTimeout(() => this.copied = false, 2500);
            }
        }
     }">
    <span class="font-mono text-xs font-bold uppercase tracking-wider text-ink-muted">{{ $label }}</span>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ $fbShareHref }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Bagikan ke Facebook"
           title="Bagikan ke Facebook"
           class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#1877F2] text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:brightness-95">
            <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
        </a>
        <a href="{{ $waShareHref }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Bagikan ke WhatsApp"
           title="Bagikan ke WhatsApp"
           class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-verified text-base text-white shadow-xs transition hover:-translate-y-0.5 hover:bg-emerald-600">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
        </a>
        <a href="{{ $xShareHref }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Bagikan ke X"
           title="Bagikan ke X"
           class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:bg-ink/85">
            <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
        </a>
        <a href="{{ $linkedinShareHref }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="Bagikan ke LinkedIn"
           title="Bagikan ke LinkedIn"
           class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#0A66C2] text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:brightness-95">
            <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
        </a>
        <button type="button"
                @click="copyLink()"
                :aria-label="copied ? 'Tautan tersalin' : 'Salin tautan'"
                :title="copied ? 'Tautan tersalin!' : 'Salin tautan'"
                :class="copied ? 'border-verified bg-verified-soft text-verified' : 'border-hairline bg-surface text-ink hover:border-brand-bright hover:text-brand'"
                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border text-sm shadow-xs transition hover:-translate-y-0.5">
            <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-link'" aria-hidden="true"></i>
        </button>
    </div>
</div>
