# Taxonomy Terms Editor

Plugin WordPress para editar termos de taxonomias diretamente no frontend através de shortcodes.

![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple)
![License](https://img.shields.io/badge/License-GPL%20v2-green)

## Descrição

O **Taxonomy Terms Editor** permite que administradores editem os nomes dos termos de qualquer taxonomia (categorias, tags, taxonomias customizadas) diretamente no frontend do site, sem precisar acessar o painel administrativo do WordPress.

### Funcionalidades

- Edição inline de termos no frontend
- Suporte a todas as taxonomias públicas
- Opção de exclusão de termos (configurável)
- Interface responsiva e moderna
- Botões de ação aparecem ao passar o mouse (hover)
- Feedback visual para ações (salvando, salvo, erro)
- Scroll automático para listas grandes
- Gerador de shortcode no painel administrativo

## Instalação

1. Faça o download do plugin
2. Extraia os arquivos para a pasta `/wp-content/plugins/taxonomy-editor/`
3. Ative o plugin no menu "Plugins" do WordPress
4. Acesse **Ferramentas > Taxonomy Editor** para gerar seu shortcode

## Uso

### Gerador de Shortcode

Acesse **Ferramentas > Taxonomy Editor** no painel administrativo para usar o gerador visual de shortcode.

### Shortcode Manual

```
[taxonomy_editor taxonomy="category" font_size="16" allow_delete="no" hide_empty="no" max_height="0" orderby="name" order="ASC"]
```

## Parâmetros do Shortcode

| Parâmetro      | Descrição                                      | Valores                                                   | Padrão     |
| -------------- | ---------------------------------------------- | --------------------------------------------------------- | ---------- |
| `taxonomy`     | Define qual taxonomia será exibida para edição | `category`, `post_tag`, ou qualquer taxonomia customizada | `category` |
| `font_size`    | Tamanho da fonte dos termos em pixels          | `10` - `48`                                               | `16`       |
| `allow_delete` | Habilita ou desabilita o botão de exclusão     | `yes` \| `no`                                             | `no`       |
| `hide_empty`   | Oculta termos sem posts associados             | `yes` \| `no`                                             | `no`       |
| `max_height`   | Altura máxima em pixels (0 = sem limite)       | `0` - `2000`                                              | `0`        |
| `orderby`      | Critério de ordenação                          | `name`, `id`, `count`, `slug`                             | `name`     |
| `order`        | Direção da ordenação                           | `ASC` \| `DESC`                                           | `ASC`      |

## Exemplos

### Editar categorias com exclusão habilitada

```
[taxonomy_editor taxonomy="category" allow_delete="yes"]
```

### Editar tags com scroll

```
[taxonomy_editor taxonomy="post_tag" max_height="400"]
```

### Editar taxonomia customizada

```
[taxonomy_editor taxonomy="genero" font_size="18" allow_delete="yes" orderby="count" order="DESC"]
```

### Lista completa com todas as opções

```
[taxonomy_editor taxonomy="category" font_size="18" allow_delete="yes" hide_empty="no" max_height="400" orderby="name" order="ASC"]
```

## Permissões

Apenas usuários com a capability `manage_categories` podem visualizar e utilizar o editor no frontend. Por padrão, isso inclui:

- Administradores
- Editores

## Screenshots

### Painel Administrativo

O gerador de shortcode permite configurar todas as opções visualmente.

### Frontend

Os termos são listados com botões de edição (lápis) e exclusão (lixeira) que aparecem ao passar o mouse.

## Requisitos

- WordPress 5.0 ou superior
- PHP 7.4 ou superior

## Changelog

### 1.0.0

- Lançamento inicial
- Gerador de shortcode no admin
- Edição inline de termos
- Suporte a exclusão de termos
- Opção de scroll para listas grandes

## Autor

**Roberto Dutra**

- Website: [mundowp.com.br](https://mundowp.com.br)

## Licença

Este plugin é licenciado sob a GPL v2 ou posterior.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

## Contribuição

Contribuições são bem-vindas! Sinta-se à vontade para abrir issues ou pull requests.

## Suporte

Para suporte, abra uma issue no repositório do GitHub ou entre em contato através do site [mundowp.com.br](https://mundowp.com.br).
