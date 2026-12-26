import statistics

laptime = input("ラップタイム")

time = [float(x) for x in laptime. split()]

print ("タイムリスト: ", laptime)

print ("平均タイム: ", statistics.mean(time),"秒")

print ("タイム標本分散: ", statistics.variance(time))

print ("タイム標準偏差: ", statistics.pstdev(time))
