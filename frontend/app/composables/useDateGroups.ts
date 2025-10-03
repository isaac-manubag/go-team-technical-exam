import { useTasksStore } from "~/stores/tasks";
import {
  startOfWeek,
  endOfWeek,
  subWeeks,
  isWithinInterval,
  parseISO,
  isToday,
  isYesterday,
  format,
  compareDesc,
} from "date-fns";

export interface DateGroup {
  date: string;
  displayLabel: string;
}

export interface GroupedDates {
  thisWeek: DateGroup[];
  lastWeek: DateGroup[];
  previousWeeks: DateGroup[];
}

export const useDateGroups = () => {
  const tasksStore = useTasksStore();

  const formatDateLabel = (dateStr: string): string => {
    const date = parseISO(dateStr);

    if (isToday(date)) {
      return "Today";
    } else if (isYesterday(date)) {
      return "Yesterday";
    } else {
      return format(date, "EEEE, MMM d");
    }
  };

  const groupedDates = computed((): GroupedDates => {
    const today = new Date();
    const todayStr = format(today, "yyyy-MM-dd");

    // Get this week bounds (Sunday to Saturday)
    const thisWeekStart = startOfWeek(today);
    const thisWeekEnd = endOfWeek(today);

    // Get last week bounds
    const lastWeekStart = startOfWeek(subWeeks(today, 1));
    const lastWeekEnd = endOfWeek(subWeeks(today, 1));

    // Extract unique dates from tasks
    const uniqueDates = new Set<string>();
    tasksStore.tasks.forEach((task) => {
      uniqueDates.add(task.task_date);
    });

    // Only add today's date if not searching (to avoid showing empty dates)
    if (!tasksStore.isSearching) {
      uniqueDates.add(todayStr);
    }

    // Sort dates in descending order (newest first)
    const sortedDates = Array.from(uniqueDates).sort((a, b) =>
      compareDesc(parseISO(a), parseISO(b))
    );

    const thisWeek: DateGroup[] = [];
    const lastWeek: DateGroup[] = [];
    const previousWeeks: DateGroup[] = [];

    sortedDates.forEach((dateStr) => {
      const date = parseISO(dateStr);

      const dateGroup: DateGroup = {
        date: dateStr,
        displayLabel: formatDateLabel(dateStr),
      };

      if (isWithinInterval(date, { start: thisWeekStart, end: thisWeekEnd })) {
        thisWeek.push(dateGroup);
      } else if (
        isWithinInterval(date, { start: lastWeekStart, end: lastWeekEnd })
      ) {
        lastWeek.push(dateGroup);
      } else {
        previousWeeks.push(dateGroup);
      }
    });

    return {
      thisWeek,
      lastWeek,
      previousWeeks,
    };
  });

  return {
    groupedDates,
  };
};
