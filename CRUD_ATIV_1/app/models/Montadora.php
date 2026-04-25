<?php 

namespace app\models;

use DateTimeImmutable;

class Montadora {

    private int $id;
    private string $nome;
    private string $pais;
    private int $anoFundacao;
    private ?string $website;
    private ?string $logo;
    private DateTimeImmutable $criadoEm;

 
    public function validar(): array
    {
        $erros = [];

        if (empty($this->nome) || strlen($this->nome) < 2) {
            $erros[] = "O nome da montadora é obrigatório e deve ter pelo menos 2 caracteres.";
        }

        if (empty($this->pais)) {
            $erros[] = "O país é obrigatório.";
        }

        if ($this->anoFundacao < 1800 || $this->anoFundacao > intval(date("Y"))) {
            $erros[] = "Ano de fundação inválido.";
        }

        if ($this->website && !filter_var($this->website, FILTER_VALIDATE_URL)) {
            $erros[] = "Website inválido.";
        }

        return $erros;
    }

    /**
     * Get the value of id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set the value of id
     */
    public function setId(int $id): self
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nome
     */
    public function getNome(): string
    {
        return $this->nome;
    }

    /**
     * Set the value of nome
     */
    public function setNome(string $nome): self
    {
        $this->nome = $nome;

        return $this;
    }

    /**
     * Get the value of pais
     */
    public function getPais(): string
    {
        return $this->pais;
    }

    /**
     * Set the value of pais
     */
    public function setPais(string $pais): self
    {
        $this->pais = $pais;

        return $this;
    }

    /**
     * Get the value of anoFundacao
     */
    public function getAnoFundacao(): int
    {
        return $this->anoFundacao;
    }

    /**
     * Set the value of anoFundacao
     */
    public function setAnoFundacao(int $anoFundacao): self
    {
        $this->anoFundacao = $anoFundacao;

        return $this;
    }

    /**
     * Get the value of website
     */
    public function getWebsite(): ?string
    {
        return $this->website;
    }

    /**
     * Set the value of website
     */
    public function setWebsite(?string $website): self
    {
        $this->website = $website;

        return $this;
    }

    /**
     * Get the value of logo
     */
    public function getLogo(): ?string
    {
        return $this->logo;
    }

    /**
     * Set the value of logo
     */
    public function setLogo(?string $logo): self
    {
        $this->logo = $logo;

        return $this;
    }

    /**
     * Get the value of criadoEm
     */
    public function getCriadoEm(): DateTimeImmutable
    {
        return $this->criadoEm;
    }

    /**
     * Set the value of criadoEm
     */
    public function setCriadoEm(DateTimeImmutable $criadoEm): self
    {
        $this->criadoEm = $criadoEm;

        return $this;
    }
}
