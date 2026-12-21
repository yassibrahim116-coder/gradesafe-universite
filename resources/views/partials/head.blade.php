<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#135bec">
<meta name="description" content="{{ setting('university_name') }} — plateforme universitaire de gestion des étudiants, notes, documents et emplois du temps.">
<meta property="og:title" content="GradeSafe — {{ setting('university_name') }}">
<meta property="og:description" content="Gestion académique centralisée : étudiants, notes, bulletins, cartes et attestations.">
<meta property="og:type" content="website">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
  tailwind.config = {
    theme: { extend: { colors: { primary: "#135bec", background: "#f6f7fb" }, fontFamily: { sans: ["Lexend", "sans-serif"] } } }
  };
</script>
<style>.material-symbols-outlined{font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24}</style>
