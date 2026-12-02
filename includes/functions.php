<?php
/**
 * Fonctions utilitaires partagées.
 */

/** Échappe une valeur pour un affichage HTML sûr. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Redirige puis arrête le script. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------- Authentification ---------- */

function is_admin(): bool
{
    return !empty($_SESSION['admin']);
}

function require_admin(): void
{
    if (!is_admin()) {
        flash('warning', 'Veuillez vous connecter en tant qu\'administrateur.');
        redirect('index.php');
    }
}

function require_candidat(): string
{
    if (empty($_SESSION['matricule'])) {
        flash('warning', 'Veuillez vous connecter avec votre matricule.');
        redirect('index.php');
    }
    return $_SESSION['matricule'];
}

/* ---------- Protection CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Requête invalide (jeton CSRF). Rechargez la page et réessayez.');
    }
}

/* ---------- Messages flash ---------- */

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function render_flashes(): string
{
    $html = '';
    foreach ($_SESSION['flash'] ?? [] as $f) {
        $html .= '<div class="alert alert-' . e($f['type']) . ' alert-dismissible fade show" role="alert">'
            . e($f['message'])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button></div>';
    }
    unset($_SESSION['flash']);
    return $html;
}

/* ---------- Règles métier ---------- */

/**
 * Calcule les moyennes d'un candidat.
 * Moyenne matière = (écrit + oral) / 2
 * Moyenne générale = (info × coef_info + anglais × coef_anglais) / (somme des coefs)
 */
function calculer_moyennes(array $notes, array $regles): array
{
    $moyInfo = ((float) $notes['info_ecrit'] + (float) $notes['info_oral']) / 2;
    $moyAng  = ((float) $notes['anglais_ecrit'] + (float) $notes['anglais_oral']) / 2;
    $coefs   = $regles['coef_info'] + $regles['coef_anglais'];
    $moyGen  = ($moyInfo * $regles['coef_info'] + $moyAng * $regles['coef_anglais']) / $coefs;

    return [
        'info'     => $moyInfo,
        'anglais'  => $moyAng,
        'generale' => $moyGen,
        'admis'    => $moyGen >= $regles['seuil_admission'],
    ];
}

/** Expression SQL de la moyenne générale (table `notes` aliasée n). */
function sql_moyenne(array $regles): string
{
    $ci = (int) $regles['coef_info'];
    $ca = (int) $regles['coef_anglais'];
    return "(((n.info_ecrit + n.info_oral) / 2) * $ci + ((n.anglais_ecrit + n.anglais_oral) / 2) * $ca) / " . ($ci + $ca);
}

/** Valide une note : nombre entre 0 et 20. Retourne la note ou null. */
function valider_note($valeur): ?float
{
    if ($valeur === null || $valeur === '') {
        return null;
    }
    $valeur = str_replace(',', '.', (string) $valeur);
    if (!is_numeric($valeur)) {
        return null;
    }
    $n = (float) $valeur;
    return ($n >= 0 && $n <= 20) ? round($n, 2) : null;
}

function fmt_note($n): string
{
    return number_format((float) $n, 2, ',', ' ');
}
