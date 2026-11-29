import { CircularProgressbar, buildStyles } from "react-circular-progressbar";
import "react-circular-progressbar/dist/styles.css";

type Props = {
    percentageUsed: number;
};

export default function ProgressBar({ percentageUsed }: Props) {
    const percentage = percentageUsed;

    return (
        <CircularProgressbar
            value={percentageUsed}
            text={`${percentage}% Gastado`}
            styles={buildStyles({
                pathColor: "#3C0366",
                trailColor: "#F5F5F5",
                textColor: "#f59e0b",
                textSize: 8,
            })}
        />
    );
}
