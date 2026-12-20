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

## Gerenciamento e fluxo de entrega

O planejamento do projeto inteiro (infraestrutura, GitOps e aplicação) fica num único quadro:

**[Kasugai Alert - quadro de entrega (GitHub Projects)](https://github.com/users/DereckSilva/projects/4/views/4)**

Cada tarefa é uma issue no repositório onde o trabalho acontece, com uma label de fase. A ordem de execução é definida pelas dependências **"blocked by"** de cada issue: uma tarefa só deve começar quando as issues que a bloqueiam estiverem fechadas.

```mermaid
flowchart LR
    subgraph TL["Terraform-Local"]
        A0["0 Pré-requisitos"] --> A1["1 Provider libvirt"] --> A2["2 Rede e discos"] --> A3["3 VMs"] --> A4["4 Cluster k3s"] --> A41["4.1 Redis"]
    end
    subgraph K8["k8s-gitops"]
        B5["5 Cluster: ArgoCD, storage, cert-manager"] --> B51["5.1 Vault com k8s auth"] --> B52["Banco e deploy da aplicação"] --> B6["6 CD com ArgoCD"]
    end
    subgraph APP["kasugai-alert"]
        C1["1 Base"] --> C11["1.1 Prototipagem"] --> C2["2 Autenticação"] --> C3["3 E-mail"] --> C4["4 Despesas"] --> C5["5 Notificações"] --> C6["6 Testes e CI"]
    end
    A4 --> B5
    C6 -->|"imagem no Docker Hub"| B52
```

| Repositório | Responsável por | Issues |
| --- | --- | --- |
| [Terraform-Local](https://github.com/DereckSilva/Terraform-Local) | VMs no KVM, cluster k3s e Redis | [ver issues](https://github.com/DereckSilva/Terraform-Local/issues?q=is%3Aissue) |
| [k8s-gitops](https://github.com/DereckSilva/k8s-gitops) | Manifests, ArgoCD, Vault e deploy | [ver issues](https://github.com/DereckSilva/k8s-gitops/issues?q=is%3Aissue) |
| [kasugai-alert](https://github.com/DereckSilva/kasugai-alert) | Aplicação Laravel + Blade e pipeline de CI | [ver issues](https://github.com/DereckSilva/kasugai-alert/issues?q=is%3Aissue) |

## Status do projeto

Em fase inicial de desenvolvimento. A aplicação, o pipeline e sua integração com o laboratório serão implementados progressivamente.

As instruções de instalação e execução local serão adicionadas conforme a evolução do projeto.
