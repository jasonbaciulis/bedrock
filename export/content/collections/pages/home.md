---
id: home
blueprint: page
title: Home
template: default
updated_by: 6d26d0a8-ff9c-4c3e-a25e-7e036508908c
updated_at: 1796300989
blocks:
  -
    id: ZbruxJDq
    type: hero_demo
    enabled: true
    title: 'The Foundation for your Statamic projects'
    text:
      -
        type: text
        text: 'Years of Statamic best practices, page-builder patterns and accessible ui-sdk web components rolled into one agent-ready starter kit. Your project starts on a solid foundation, so you skip the plumbing and ship faster.'
    buttons:
      -
        id: KdAsb0Ad
        label: 'Get started'
        link_type: url
        target_blank: false
        url: 'https://statamic.com/starter-kits/jasonbaciulis/bedrock'
        variant: primary
      -
        id: ALbCABEq
        label: 'View components'
        link_type: url
        target_blank: false
        url: '#components'
        variant: secondary
    video: 'https://youtu.be/CqfhlMizZy4?si=HdQfBZlY59T0UFhE'
  -
    id: s343JCRf
    type: style_guide
    enabled: true
  -
    id: m3e8vdlz
    title: 'Project inquiry'
    text:
      -
        type: text
        text: 'Demo contact form with sections and conditional fields. This static demo does not send submissions.'
    form: contact
    type: contact
    enabled: true
    success_message: 'Thanks! We got your inquiry and will get back to you within 24 hours.'
    submit_label: 'Submit the inquiry'
  -
    id: m4seyrjx
    title: 'Recent posts'
    text:
      -
        type: text
        text: 'Everything about marketing, growth and running a business.'
    query: latest
    limit: 3
    type: blog_excerpt
    enabled: true
  -
    id: UXTueUcZ
    block_type: collapsed
    title: 'Frequently asked questions'
    type: faqs
    enabled: true
    items:
      -
        id: m3e8xdmv
        title: 'What is this Statamic starter kit anyway?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'My goal is to make this the go-to Statamic starter kit for marketing, public sector and content-heavy editorial sites. It is built on '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://ui-sdk.dev/docs/web-components'
                      rel: noopener
                      target: _blank
                      title: null
                text: ui-sdk
              -
                type: text
                text: ', so it ships with the components a site needs, like form fields, dialogs, menus, tabs, accordions and carousels, and you can easily build your own when a project needs something new. That covers 100% of projects. It also uses the cleaner component tag syntax for Antlers introduced in Statamic 6, and ships with block and set scaffolding commands to speed up your process.'
        type: item
        enabled: true
      -
        id: 8fEzuNYK
        title: 'Is there documentation available?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'There is no separate docs site but you can check '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://github.com/jasonbaciulis/bedrock/blob/main/DOCUMENTATION.md'
                      rel: noopener
                      target: _blank
                      title: null
                text: DOCUMENTATION.md
              -
                type: text
                text: ' and the code is pretty well commented with relevant links to officials '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://statamic.dev/'
                      rel: noopener
                      target: _blank
                      title: null
                text: 'Statamic docs'
              -
                type: text
                text: .
        type: item
        enabled: true
      -
        id: mk7wq2cz
        title: 'Why web components?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'I love Alpine.js, but '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://ui-sdk.dev/docs/web-components'
                      rel: noopener
                      target: _blank
                      title: null
                text: ui-sdk
              -
                type: text
                text: ' offers a much more complete library of web components and agent-ready behaviors to build your UI. It brings to web components the level of detail that only frameworks like React had until now. So I think it no longer makes sense to reinvent the wheel and build and maintain UI components in Alpine.js when something like ui-sdk exists.'
          -
            type: paragraph
            content:
              -
                type: text
                text: 'I still use Alpine.js for simple interactions, and to connect the Alpine.js driver of Statamic forms to the ui-sdk form components.'
        type: item
        enabled: true
      -
        id: m3ctoy43
        title: 'Is this starter kit suitable for production?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Absolutely! I use it for all client projects and actively maintain it.'
        type: item
        enabled: true
      -
        id: eGOG3jlZ
        title: 'What if I encounter bugs?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Report them on '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://github.com/jasonbaciulis/bedrock/issues'
                      rel: noopener
                      target: _blank
                      title: null
                text: GitHub
              -
                type: text
                text: ', and I''ll address them faster than you can say "cache cleared." Or, you know, turn it off and on again.'
        type: item
        enabled: true
      -
        id: m3csin0x
        title: 'Can I contribute to this project?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'I welcome pull requests, bug reports or suggestions. Let me know what you think on '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://github.com/jasonbaciulis/bedrock/discussions'
                      rel: noopener
                      target: _blank
                      title: null
                text: 'GitHub discussions'
              -
                type: text
                text: .
        type: item
        enabled: true
      -
        id: m3csj20j
        title: 'Does it come with unit tests?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Yes. Every pull request runs the full suite in CI: Pest tests with 100% code coverage and 100% type coverage, architecture tests, PHPStan, Pint, Rector and Prettier. Browser tests also visit every published page and fail on JavaScript errors or accessibility issues.'
        type: item
        enabled: true
      -
        id: m3csjdp0
        title: 'Will this make me a better developer?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Absolutely. You can learn how to fully utilize what Statamic has to offer and reduce your build time.'
        type: item
        enabled: true
      -
        id: m3csjp9r
        title: 'Is there a dark mode?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'The code is dark mode by default. Light mode was deprecated after too many developers complained about the glare.'
        type: item
        enabled: true
      -
        id: m3cskr7k
        title: 'Can I customize the components?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Yes, all of them. The components use '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://ui-sdk.dev/docs/web-components'
                      rel: noopener
                      target: _blank
                      title: null
                text: ui-sdk
              -
                type: text
                text: ', a library of UI behaviors: keyboard navigation, focus, selection, dismissal, popups and the ARIA they need. ui-sdk renders no styles of its own, so each component is an Antlers partial with Tailwind classes that you own and change.'
          -
            type: paragraph
            content:
              -
                type: text
                text: 'When a project needs a component that ui-sdk does not ship, you build it from the same behaviors, and it gets the same keyboard, focus and right-to-left support. Bedrock is fully agent-ready: it includes the ui-sdk skill, so your AI coding agent can load it and build new components the correct way. ui-sdk can also make the interface itself usable by AI agents through WebMCP.'
        type: item
        enabled: true
      -
        id: m3csk1z8
        title: 'How often is this starter kit updated?'
        text:
          -
            type: paragraph
            content:
              -
                type: text
                text: 'Bedrock operates on a quantum schedule—updates both have and have not been made until you check the commit history. On a more serious note, I’m constantly refining Bedrock—just look at the '
              -
                type: text
                marks:
                  -
                    type: link
                    attrs:
                      href: 'https://github.com/jasonbaciulis/bedrock/releases'
                      rel: noopener
                      target: _blank
                      title: null
                text: 'release history'
              -
                type: text
                text: .
        type: item
        enabled: true
seo:
  title: 'The Foundation for Statamic projects'
  description: 'Agent-ready Statamic starter kit with accessible ui-sdk web components and a block page builder.'
  image: images/bedrock-screenshot-social.png
---
