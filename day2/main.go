package main

import (
	"fmt"
	"log"
	"os"
	"slices"
	"strings"
)

// var f = "test_input.txt"

var f = "input.txt"

type Robot struct {
	pattern []string
	steps   int
}

func NewRobot(pattern []string) *Robot {
	return &Robot{
		pattern: pattern,
		steps:   0,
	}
}

func (r *Robot) step() {
	r.steps++
	first, rest := r.pattern[0], r.pattern[1:]
	r.pattern = append(rest, first)
}

func (r *Robot) Navigate(target string) {
	for {
		r.step()
		if r.pattern[0] == target {
			return
		}
	}
}

type Program struct {
	pattern            []string
	sortedInstructions []string
	totalDistance      int
}

func NewProgram(instructions []string) *Program {
	p := &Program{
		pattern:            []string{"r", "o", "y", "g", "b", "v"},
		sortedInstructions: []string{},
		totalDistance:      0,
	}
	p.sort(instructions)
	p.totalDistance = p.calculateDistance()
	return p
}

func (p *Program) sort(instructions []string) {
	var si []string
	for _, c := range []string{"r", "v", "b", "g", "y", "o"} {
		for _, instr := range instructions {
			if c == instr {
				si = append(si, c)
			}
		}
	}
	p.sortedInstructions = si
}

func (p *Program) distance(from, to string) int {
	if from == to {
		return 6
	}
	i := slices.Index(p.pattern, from)
	j := slices.Index(p.pattern, to)
	res := j - i
	if res < 0 {
		res += 6
	}
	return res
}

func (p *Program) calculateDistance() int {
	d := 0
	for i, to := range p.sortedInstructions {
		if i == 0 {
			d += 6
			continue
		}
		from := p.sortedInstructions[i-1]
		d += p.distance(from, to)
	}
	return d
}

func main() {
	d, err := os.ReadFile(f)
	if err != nil {
		log.Fatal(err)
	}

	instructions := strings.Split(strings.TrimSpace(string(d)), "")

	// Part 1
	robot := NewRobot([]string{"r", "o", "y", "g", "b", "v"})

	for _, ins := range instructions {
		robot.Navigate(ins)
	}

	fmt.Println(robot.steps)

	// Part 2
	program := NewProgram(instructions)

	fmt.Println(program.totalDistance)
}
