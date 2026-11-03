# Catstat

A companion site for [Lynxsie's](https://www.twitch.tv/lynxsiethewarmest) cat
collector chat minigame in 2 parts -- a serverside app (in `site`) and a
clientside syncing script (meant to be ran by the streamer, in `sync_script`).

## Dev setup (server)

The server side requires PHP and [Composer](https://getcomposer.org/).

1. `cd site`
2. `composer update` to install packages
3. `cp .env.example .env` and tweak the newly-created `.env` to your liking
4. `cd public` then `php -S localhost:8080` to start dev server

## Setup (script)

The client side requires Python and [uv](https://docs.astral.sh/uv/).

1. `cd sync_script`
2. copy `.env.example` to `.env` and set values accordingly
3. `uv run main.py` to install packages and run

## Sprite Licensing

The current cat sprites are by [David Revoy](https://framagit.org/Deevad/cat-avatar-generator),
under the CC-By 4.0 license. (Though we are working on our own sprites!!)
