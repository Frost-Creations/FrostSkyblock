# Hypixel SkyBlock - Zombie Slayer Complete Technical Reference

> **Source Data:** Compiled directly from official Hypixel SkyBlock Wiki documentation (`/w/Zombie_Slayer` and `/w/Revenant_Horror`).
> **Purpose:** Technical specification document for implementation within `FrostSkyblockCore`.

---

## 1. Overview & Core Features

* **Slayer Line:** Zombie Slayer (Revenant Horror & Atoned Horror).
* **Primary Objective:** Kill Zombies to fill the Slayer Quest Combat XP bar, spawn minibosses, and defeat the final boss.
* **Guaranteed Boss Drop:** Every boss kill drops **Revenant Flesh**.
* **Primary Crafting Resources:** Revenant Flesh, Revenant Viscera.

---

## 2. Location Mobs Experience Table

The following mobs grant progress towards completing an active Zombie Slayer quest (Base Combat XP shown):

| Location | Mob Name | Level | Base Combat XP |
| :--- | :--- | :--- | :--- |
| **Graveyard** | Zombie | Lv 1 | 6 |
| **Graveyard** | Zombie Villager | Lv 1 | 7 |
| **Graveyard** | Zombie Villager | Lv 2 | 8 |
| **Crypts** | Crypt Ghoul | Lv 30 | 36 |
| **Crypts** | Golden Ghoul | Lv 60 | 50 |
| **Deep Caverns** | Lapis Zombie | Lv 7 | 12 |
| **Deep Caverns** | Miner Zombie | Lv 15 | 20 |
| **Deep Caverns** | Miner Zombie | Lv 20 | 24 |
| **Jungle** | Key Guardian | Lv 100 | 60 |
| **Mythological Ritual** | Minos Hunter | Lv 15 | 50 |
| **Mythological Ritual** | Blessed Minos Hunter | Lv 25 | 100 |
| **Mythological Ritual** | Stalwart Minos Hunter | Lv 60 | 150 |
| **Mythological Ritual** | Venerable Minos Hunter | Lv 80 | 200 |
| **Mythological Ritual** | Exalted Minos Hunter | Lv 125 | 250 |
| **Mythological Ritual** | Empyrean Minos Hunter | Lv 200 | 300 |

---

## 3. Miniboss System & Spawn Mechanics

* **Base Spawn Chance:** **20% chance** per valid Zombie kill while a **Tier III or higher** Slayer Quest is active.
* **Spawn Prerequisites:**
  1. **Progress Requirement:** Player must have accumulated at least **19% quest progress** since the last miniboss spawn (can be reduced multiplicatively by items such as *Estranged Taikan Mask*).
  2. **Cooldown:** At least **1 second** must have elapsed since the last miniboss spawn.
  3. **Roll Success:** 20% random roll succeeds.
* **Stronger Variant Rule:** For Tier IV and Tier V quests, minibosses can spawn as either a Standard Variant or a Stronger Variant. There is a **20% (1 in 5)** chance for the spawn to roll as the Stronger Variant.

### Miniboss Stats & Drops

| Mob Name | Level | Health | Damage | Quest Tier | Variant Type | Item Drops | Non-Item Drops |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Revenant Sycophant** | Lv 114 | 50,000 | 400 | Tier III | Standard | 1x Revenant Flesh | +855 Combat XP, 1 Coin, 342 Exp |
| **Revenant Champion** | Lv 179 | 250,000 | 800 | Tier IV | Standard | 2x Revenant Flesh | +1,342 Combat XP, 1 Coin, 537 Exp |
| **Deformed Revenant** | Lv 217 | 500,000 | 1,200 | Tier IV | Stronger (20%) | 5x Revenant Flesh | +1,627 Combat XP, 1 Coin, 651 Exp |
| **Atoned Champion** | Lv 271 | 1,000,000 | 2,400 | Tier V | Standard | 2x Revenant Flesh | +1,626 Combat XP, 1 Coin, 813 Exp |
| **Atoned Revenant** | Lv 329 | 2,500,000 | 3,600 | Tier V | Stronger (20%) | 5x Revenant Flesh | +1,974 Combat XP, 1 Coin, 987 Exp |

---

## 4. Leveling Progression & Permanent Rewards (Levels 1–9)

All stat bonuses listed are permanent additions to the player's profile stats.

| Level | Required XP | Rank Title | Permanent Stat Rewards | Unlocked Items & Recipes | Unlocked Drop Tiers |
| :---: | :--- | :--- | :--- | :--- | :--- |
| **1** | 5 | Noob | +2 Health, 15 SkyBlock XP | — | Guaranteed (T1+), Occasional (T2+) |
| **2** | 15 | Novice | +2 Health, 25 SkyBlock XP | Wand of Healing, Zombie Ring | Rare (T2+) |
| **3** | 200 | Skilled | +3 Health, 35 SkyBlock XP | Undead Catalyst, Revenant Falchion, Wand of Mending | Extraordinary (T2+) |
| **4** | 1,000 | Destroyer | +3 Health, 50 SkyBlock XP | Crystallized Heart, Small Slayer Sack | Extraordinary (T3+), Pray RNGesus (T3+) |
| **5** | 5,000 | Bulldozer | +4 Health, 75 SkyBlock XP | Revenant Minion I, Devour Ring | Extraordinary (T3+) |
| **6** | 20,000 | Savage | +4 Health, 100 SkyBlock XP | Revenant Catalyst, Reaper Falchion, Wand of Restoration, Revived Heart | Extraordinary (T2+), Pray RNGesus (T4+) |
| **7** | 100,000 | Deathripper | +5 Health, 125 SkyBlock XP | Scythe Blade, Reaper Mask, Wand of Atonement | Occasional (T5), Pray RNGesus (T4+/T5), RNGesus Incarnate (T5) |
| **8** | 400,000 | Necromancer | +5 Health, +30 HP Regen, 150 SkyBlock XP | Zombie Brain Mixin, Halberd of the Shredded, Tier V Atoned Horror | — |
| **9** | 1,000,000 | Grim Reaper | +6 Health, 150 SkyBlock XP | Reaper Gem, Warden Helmet | Bartender Unlocks |

---

## 5. Unlocked Items & Crafting Recipes

* **Weapons:** Revenant Falchion, Reaper Falchion, Halberd of the Shredded, Reaper Scythe
* **Armor & Helmets:** Revenant Armor, Reaper Armor, Crystallized Heart, Revived Heart, Reaper Mask, Warden Helmet
* **Wands & Accessories:** Wand of Healing, Wand of Mending, Wand of Restoration, Wand of Atonement, Zombie Ring, Zombie Artifact, Devour Ring, Voodoo Doll, Small Slayer Sack, Reaper Orb, Revenant Viscera
* **Minions & Catalysts:** Revenant Minion, Undead Catalyst, Revenant Catalyst, Zombie Brain Mixin, Reaper Gem

---

## 6. Boss Tiers, Requirements & Base Stats

| Tier | Boss Name | Level | Cost | Combat XP Required | Requirements | Slayer XP Reward | Health | Base Damage / DPS | Non-Item Drops |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Tier I** | Revenant Horror | Lv 7 | 2,000 Coins | 100 | None | 5 XP | 500 | 15 / sec | 1 Coin, 5 Combat XP, 1 Exp Orb |
| **Tier II** | Revenant Horror | Lv 44 | 7,500 Coins | 1,000 | Combat V, Tier I | 25 XP | 20,000 | 25 / sec | 1 Coin, 5 Combat XP, 1 Exp Orb |
| **Tier III** | Revenant Horror | Lv 137 | 20,000 Coins | 2,500 | Combat X, Tier II | 100 XP | 400,000 | 120 / sec | 1 Coin, 5 Combat XP, 1 Exp Orb |
| **Tier IV** | Revenant Horror | Lv 217 | 50,000 Coins | 5,000 | Combat XV, Tier III | 500 XP | 1,500,000 | 400 / sec | 1 Coin, 5 Combat XP, 1 Exp Orb |
| **Tier V** | Atoned Horror | Lv 377 | 100,000 Coins | 10,000 | Combat XXV, Slayer VII, Tier IV | 1,500 XP | 10,000,000 | 2,400 / sec *(Melee & Magic)* | 1 Coin, 5 Combat XP, 1 Exp Orb |

---

## 7. Detailed Boss Mechanics & Special Abilities

### General Characteristics & Immunities
* **Movement:** Fast pace, deals scythe melee damage, receives a speed boost upon being damaged.
* **Immunities:** Immune to potion debuffs, arrow attacks (arrows heal the boss), Aspect of the Dragons ability, Ice Spray Wand, Voodoo Doll DoT, and magic damage (Tier V).
* **Out-of-Combat Regeneration:** Rapidly regenerates health if it does not deal damage to a player for a short duration (+40% delay before regen starts). Hitting a player immediately interrupts regeneration.
* **Slam Dunk Attack (Tier III+):** Pulls the player directly to the boss dealing **True Damage** and high knockback if the target remains in the exact same block space for too long.
* **Fail Conditions:**
  * 3-minute quest timer expires.
  * Boss enters the Village area (despawns immediately).

### Tier-Specific Abilities

#### Tier I Ability
* **Life Drain:** Drains player Health every few seconds to heal itself.

#### Tier II Ability
* **Pestilence:** Deals Area of Effect (AoE) magic damage every second and reduces player armor by 25%.

#### Tier III & Tier IV Ability
* **Enrage:**
  * After **40 seconds** of continuous combat, enters a **"Mad"** state.
  * After another **5 seconds** (at 45 seconds total), enters an **"Enraged"** state for **12 seconds**, gaining significantly increased movement speed and melee damage.

#### Tier V (Atoned Horror) Abilities
* **Immunities & Resistances:** Immune to all magic/ability damage, Wither Skeleton Pet's *Death's Touch*, and *Bonemerang* damage.
* **Redemption (Passive Regeneration):** Passive regeneration healing **1/1,000th of max health per second** (10,000 HP/sec base).
* **Explosive Assault (TNT Throwing):**
  * Every second, places a target marker under the player's feet and throws a TNT block.
  * Explodes on impact, dealing percentage max HP damage based on proximity.
  * **Healing Penalty:** If a player is hit by TNT, Atoned Horror heals **+500,000 Health**.
  * **Enhanced Stage:** Upon dropping below 1/3 HP (3,333,333 HP), throws TNT **twice as fast**.
* **Thermonuclear ("Boom!" / Lightning Barrage):**
  * After **30 seconds**, freezes in place as an expanding bedrock ring forms at its feet.
  * Displays **"Boom!"** above its head with a 5-second countdown while nearby mobs flee.
  * At 0s, unleashes a barrage of lightning within a 7-block radius, dealing instant lethal damage that **bypasses** End Stone Sword and Mithril Coat protections.

---

## 8. Detailed Drop Tables & Probability Weights

*(Weight pool logic reflects SkyBlock internal drop mechanics)*

### Tier I Drops
* **Revenant Flesh:** 1–3 | *Guaranteed* (Weight: 10,000 | Token Pool)
* **Matcha Dye:** 1 | *RNGesus Incarnate* (Weight: 1.0e-7 | Separate Pool)

### Tier II Drops
* **Revenant Flesh:** 9–18 | *Guaranteed* (Weight: 10,000 | Token Pool)
* **Foul Flesh:** 1 | *Occasional* (Weight: 2,000 | Main Pool)
* **Undead Catalyst:** 1 | *Extraordinary* (Weight: 250 | Main Pool, Req. Slayer Lv 3)
* **Revenant Catalyst:** 1 | *Extraordinary* (Weight: 125 | Main Pool, Req. Slayer Lv 6)
* **Pestilence Rune I:** 1 | *Extraordinary* (Weight: 83 | Extra Pool, Req. Slayer Lv 2)
* **Matcha Dye:** 1 | *RNGesus Incarnate* (Weight: 4.0e-7 | Separate Pool)

### Tier III Drops
* **Revenant Flesh:** 30–50 | *Guaranteed* (Weight: 10,000 | Token Pool)
* **Foul Flesh:** 1–2 | *Occasional* (Weight: 2,000 | Main Pool)
* **Pestilence Rune I:** 1 | *Extraordinary* (Weight: 333 | Extra Pool, Req. Slayer Lv 2)
* **Undead Catalyst:** 1 | *Extraordinary* (Weight: 250 | Main Pool, Req. Slayer Lv 3)
* **Revenant Catalyst:** 1 | *Extraordinary* (Weight: 125 | Main Pool, Req. Slayer Lv 6)
* **Revenant Shard:** 1 | *Extraordinary* (Weight: 100 | Main Pool)
* **Enchanted Book (Smite VI):** 1 | *Pray RNGesus* (Weight: 50 | Main Pool, Req. Slayer Lv 4) *(Note: Displays "Crazy Rare Drop" message on T3)*
* **Beheaded Horror:** 1 | *Pray RNGesus* (Weight: 10 | Main Pool, Req. Slayer Lv 5)
* **Matcha Dye:** 1 | *RNGesus Incarnate* (Weight: 1.0e-6 | Separate Pool)

### Tier IV Drops
* **Revenant Flesh:** 50–64 | *Guaranteed* (Weight: 10,000 | Token Pool)
* **Foul Flesh:** 2–3 | *Occasional* (Weight: 2,000 | Main Pool)
* **Pestilence Rune I:** 1 | *Rare* (Weight: 833 | Extra Pool, Req. Slayer Lv 2)
* **Revenant Shard:** 1 | *Extraordinary* (Weight: 150 | Main Pool)
* **Revenant Catalyst:** 1 | *Extraordinary* (Weight: 125 | Main Pool, Req. Slayer Lv 6)
* **Undead Catalyst:** 1 | *Extraordinary* (Weight: 75 | Main Pool, Req. Slayer Lv 3)
* **Enchanted Book (Smite VI):** 1 | *Pray RNGesus* (Weight: 50 | Main Pool, Req. Slayer Lv 4)
* **Beheaded Horror:** 1 | *Pray RNGesus* (Weight: 20 | Main Pool, Req. Slayer Lv 5)
* **Snake Rune I:** 1 | *Pray RNGesus* (Weight: 20 | Extra Pool, Req. Slayer Lv 6)
* **Festering Maggot:** 1 | *Pray RNGesus* (Weight: 10 | Main Pool, Req. Slayer Lv 6)
* **Scythe Blade:** 1 | *Pray RNGesus* (Weight: 7 | Main Pool, Req. Slayer Lv 7)
* **Paragon Shard:** 1 | *Pray RNGesus* (Weight: 0.0025 | Separate Pool, Req. Slayer Lv 5)
* **Matcha Dye:** 1 | *RNGesus Incarnate* (Weight: 2.0e-6 | Separate Pool)

### Tier V Drops (Atoned Horror)
* **Revenant Flesh:** 63–64 | *Guaranteed* (Weight: 10,000 | Token Pool)
* **Foul Flesh:** 3–4 | *Occasional* (Weight: 2,000 | Main Pool)
* **Revenant Viscera:** 1–2 | *Occasional* (Weight: 2,000 | Main Pool, Req. Slayer Lv 7)
* **Pestilence Rune I:** 1 | *Rare* (Weight: 833 | Extra Pool, Req. Slayer Lv 2)
* **Undead Catalyst:** 1 | *Extraordinary* (Weight: 250 | Main Pool, Req. Slayer Lv 3)
* **Revenant Shard:** 1 | *Extraordinary* (Weight: 200 | Main Pool)
* **Revenant Catalyst:** 1 | *Extraordinary* (Weight: 125 | Main Pool, Req. Slayer Lv 6)
* **Enchanted Book (Smite VI):** 1 | *Pray RNGesus* (Weight: 50 | Main Pool, Req. Slayer Lv 4)
* **Beheaded Horror:** 1 | *Pray RNGesus* (Weight: 20 | Main Pool, Req. Slayer Lv 5)
* **Snake Rune I:** 1 | *Pray RNGesus* (Weight: 20 | Extra Pool, Req. Slayer Lv 6)
* **Festering Maggot:** 1 | *Pray RNGesus* (Weight: 20 | Main Pool, Req. Slayer Lv 6)
* **Scythe Blade:** 1 | *Pray RNGesus* (Weight: 15 | Main Pool, Req. Slayer Lv 7)
* **Shredded Sinew:** 1 | *Pray RNGesus* (Weight: 8 | Main Pool, Req. Slayer Lv 7)
* **Severed Hand (Smite VII):** 1 | *Pray RNGesus* (Weight: 7 | Main Pool, Req. Slayer Lv 7)
* **Warden Heart:** 1 | *RNGesus Incarnate* (Weight: 2 | Main Pool, Req. Slayer Lv 7)
* **Paragon Shard:** 1 | *Pray RNGesus* (Weight: 0.005 | Separate Pool, Req. Slayer Lv 5)
* **Matcha Dye:** 1 | *RNGesus Incarnate* (Weight: 4.0e-6 | Separate Pool)

---

## 9. Combat Tactics & Strategies

* **Armor Progression:**
  * Tier III: Dragon Armor set reforged to Fierce.
  * Tier IV: Shadow Assassin Armor (Ancient) or Necron's Armor.
* **Weapon Pairing:** Reaper Falchion or Halberd of the Shredded with Smite VI/VII and Life Steal.
* **Enrage Strategy:** Disengage and kite the boss during its 12-second Enraged state.
* **Movement:** Constantly change positions to avoid triggering the **Slam Dunk** true damage pull.
* **Healing Support:** Wand of Restoration / Wand of Atonement + Mana/Power Orbs.
