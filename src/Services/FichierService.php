<?php
namespace Services;

class FichierService
{
    private string $dossierUpload;

    public function __construct(string $dossierUpload = __DIR__ . '/../../public/uploads')
    {
        $this->dossierUpload = $dossierUpload;
    }

    /**
     * Upload un fichier avec limite 20 Mo et compression des images.
     * Retourne un tableau d'infos (nom original, chemin, type, taille).
     */
    public function upload(array $fichier): array
    {
        if (!isset($fichier['error']) || $fichier['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException("Erreur lors de l'upload du fichier.");
        }

        // Taille max 20 Mo
        if ($fichier['size'] > 20 * 1024 * 1024) {
            throw new \RuntimeException("Le fichier ne doit pas dépasser 20 Mo.");
        }

        $nomOriginal = $fichier['name'];
        $typeMime    = mime_content_type($fichier['tmp_name']);
        $extension   = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));
        $nomStocke   = uniqid('fichier_', true) . '.' . $extension;
        $cheminFinal = rtrim($this->dossierUpload, '/') . '/' . $nomStocke;

        if (!is_dir($this->dossierUpload)) {
            mkdir($this->dossierUpload, 0777, true);
        }

        // Compression pour JPG/PNG, copie simple pour le reste
        if (in_array($typeMime, ['image/jpeg', 'image/png'], true)) {
            $this->compresserImage($fichier['tmp_name'], $cheminFinal, $typeMime);
        } else {
            if (!move_uploaded_file($fichier['tmp_name'], $cheminFinal)) {
                throw new \RuntimeException("Impossible de déplacer le fichier uploadé.");
            }
        }

        return [
            'nom_original'  => $nomOriginal,
            'nom_stocke'    => $nomStocke,
            'chemin'        => 'uploads/' . $nomStocke,
            'type_mime'     => $typeMime,
            'taille_octets' => filesize($cheminFinal),
        ];
    }

    private function compresserImage(string $source, string $destination, string $typeMime): void
    {
        if (!function_exists('imagecreatefromjpeg') || !function_exists('imagejpeg') || !function_exists('imagecreatefrompng') || !function_exists('imagepng')) {
            $this->deplacerFichier($source, $destination);
            return;
        }

        try {
            if ($typeMime === 'image/jpeg') {
                $image = imagecreatefromjpeg($source);
                imagejpeg($image, $destination, 70); // qualité 70%
            } elseif ($typeMime === 'image/png') {
                $image = imagecreatefrompng($source);
                imagepng($image, $destination, 6);   // compression niveau 6
            } else {
                throw new \RuntimeException("Format d'image non supporté.");
            }

            if (isset($image)) {
                imagedestroy($image);
            }
        } catch (\Throwable $e) {
            $this->deplacerFichier($source, $destination);
        }
    }

    private function deplacerFichier(string $source, string $destination): void
    {
        if (is_uploaded_file($source)) {
            if (!move_uploaded_file($source, $destination)) {
                throw new \RuntimeException("Impossible de déplacer l'image uploadée.");
            }
            return;
        }

        if (!copy($source, $destination)) {
            throw new \RuntimeException("Impossible de copier l'image vers le dossier d'upload.");
        }
    }
}