{{-- Tailwind dan ikon untuk halaman admin yang memakai layouts.admin. --}}
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#C2410C',
          peach: '#FFEDD5',
          soft: '#FFF1E6',
          warm: '#FFF8F0',
          line: '#FED7AA',
          ink: '#1F2937',
          muted: '#6B7280',
          kuning: '#FEF3C7',
        },
        fontFamily: {
          sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          mono: ['"Red Hat Mono"', 'monospace'],
        },
      },
    },
  };
</script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">
