<?php

class Panier
{
    private array $articles = [];

    public function ajouterArticle(string $nom, float $prix, int $quantite = 1): void
    {
        if ($prix < 0 || $quantite <= 0) {
            throw new InvalidArgumentException("Prix ou quantité invalide.");
        }
        $this->articles[] = ['nom' => $nom, 'prix' => $prix, 'quantite' => $quantite];
    }

    public function calculerTotal(): float
    {
        $total = 0;
        foreach ($this->articles as $article) {
            $total += $article['prix'] * $article['quantite'];
        }
        return $total;
    }

    public function appliquerRemise(float $pourcentage): float
    {
        if ($pourcentage < 0 || $pourcentage > 100) {
            throw new InvalidArgumentException("Pourcentage invalide.");
        }
        return $this->calculerTotal() * (1 - $pourcentage / 100);
    }
}