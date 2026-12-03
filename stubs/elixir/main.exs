fpath = "test_input.txt"
# fpath = "input.txt"

lines =
  fpath
  |> File.read!()
  |> String.split("\n", trim: true)

for l <- lines, do: IO.puts l
