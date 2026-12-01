#!/usr/bin/env python3

#f = 'test_input.txt'
f = 'input.txt'

with open(f, 'r') as f:
    lines = [int(line.strip()) for line in f.readlines() if line.strip()]


m = {}

for line in lines:
    if line not in m:
        m[line] = 1
        continue
    m[line] += 1

ms = dict(sorted(m.items(), key=lambda item: item[1], reverse=True))

print(ms)

top_3 = list(ms.keys())[0:3]

print(top_3)

ans1 = 1
for n in top_3:
    ans1 *= n

print(ans1)

bot_3 = list(reversed(list(ms.keys())))[0:3]
print(bot_3)

ans2 = 1
for n in bot_3:
    ans2 *= n

print(ans2)
