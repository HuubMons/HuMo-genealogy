---
layout: page
title: Bots and server load
---
#### Bots and server load

Since 2025 many genealogy websites are visited by large numbers of bots.
These bots request pages very fast, often with strange or non-existing links.
This can make a website slow, fill the error log, or even overload the server.
Some providers will temporarily block a website with too much traffic.

HuMo-genealogy has a few options to limit the damage, but bots can only
really be stopped before they reach the website.

#### What HuMo-genealogy can do

In the admin settings there are options to limit visitor traffic:

* **Maximum number of visitors:** if more visitors than this number are
  active within 10 minutes, the website is temporarily limited.
  Leave this field empty, or set it to 0, if you do not want a limit.
  A very low number is not recommended: normal visitors will also be blocked.
* **Only show basic genealogy pages for visitors:** special reports are
  disabled for visitors, so bots cannot burden the database with heavy reports.
  This helps, but bots can still request the basic pages.
* **E-mail notification:** fill in both the sender address and the address
  to send the notification to. A notification is only sent at the moment
  the visitor limit starts, not at every visit after that.
  If the mail is sent from a Gmail address, use the SMTP settings in
  HuMo-genealogy with a Google app password, or use an e-mail address
  of your own domain.

#### Cloudflare

The best solution we found is Cloudflare, placed in front of the website.
Cloudflare is free for most websites. Bots are then stopped before they
reach your server.

In our experience normal Cloudflare settings were not always enough,
because bots look more and more like normal browsers.
The **"Under Attack"** mode in Cloudflare did stop them: every visitor
first gets a short check in the browser, after that the website works normally.
For a genealogy website this short delay is usually acceptable.

#### What does not work

Blocking IP addresses one by one does not work: bots use many different
IP addresses, and the addresses keep changing.
Filtering strange links inside HuMo-genealogy also does not solve it:
the bots use non-existing and constantly changing links, and every
request still reaches the server.

#### Summary

1. Update HuMo-genealogy to the latest version.
2. Use the visitor limit and basic pages options if your server is overloaded.
3. For a real solution, put Cloudflare in front of your website,
   and enable "Under Attack" mode if bots still get through.
