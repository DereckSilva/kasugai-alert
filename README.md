# Kasugai Alert

Kasugai Alert é uma aplicação web de despesas pessoais desenvolvida como parte de um laboratório DevOps.

O objetivo do projeto é praticar o ciclo completo de entrega de software, desde a alteração do código-fonte até a execução de uma nova versão da aplicação em Kubernetes, utilizando CI/CD e GitOps.

## A aplicação

A aplicação será construída em Laravel, com uma interface para registro de despesas e acompanhamento de vencimentos.

| Tecnologia | Finalidade |
| --- | --- |
| Laravel | Lógica da aplicação e autenticação |
| Blade e Tailwind CSS | Interface web |
| Redis | Sessões e filas |

## Arquitetura do laboratório

O laboratório é dividido em três repositórios, cada um com sua responsabilidade.

| Repositório | Responsabilidade |
| --- | --- |
| **kasugai-alert** | Código-fonte, testes, imagem Docker e pipeline do GitHub Actions. |
| [k8s-gitops](https://github.com/DereckSilva/k8s-gitops) | Manifests Kubernetes e versionamento do estado desejado do cluster. |
| [Terraform-Local](https://github.com/DereckSilva/Terraform-Local) | Provisionamento da infraestrutura, instalação do k3s e do Argo CD. |

## Fluxo de entrega

A cada atualização na branch `main`, o pipeline seguirá o fluxo abaixo.

```mermaid
flowchart TD
    A[Atualização na main] --> B[GitHub Actions]
    B --> C{Testes}
    C -->|Falha| D[Pipeline interrompido]
    C -->|Sucesso| E[Build da imagem Docker]
    E --> F[Publicação no Docker Hub]
    F --> G[Atualização do manifest no k8s-gitops]
    G --> H[Sincronização pelo Argo CD]
    H --> I[Nova versão no Kubernetes]
```

Com os testes aprovados, o GitHub Actions publica uma imagem versionada no Docker Hub e atualiza a referência da imagem no repositório GitOps. O Argo CD sincroniza o estado desejado e o Kubernetes baixa a nova imagem para executar a aplicação.

## Status do projeto

Em fase inicial de desenvolvimento. A aplicação, o pipeline e sua integração com o laboratório serão implementados progressivamente.

As instruções de instalação e execução local serão adicionadas conforme a evolução do projeto.
