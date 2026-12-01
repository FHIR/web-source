# Resource average-blood-pressure-example-1 (Observation)



## Resource Content

```json
{
  "resourceType" : "Observation",
  "id" : "average-blood-pressure-example-1",
  "meta" : {
    "profile" : ["http://hl7.org/fhir/us/core/StructureDefinition/us-core-average-blood-pressure|7.0.0"]
  },
  "status" : "final",
  "category" : [{
    "coding" : [{
      "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
      "code" : "vital-signs",
      "display" : "Vital Signs"
    }],
    "text" : "Vital Signs"
  }],
  "code" : {
    "coding" : [{
      "system" : "http://loinc.org",
      "code" : "96607-7",
      "display" : "Blood pressure panel mean systolic and mean diastolic"
    }],
    "text" : "Avg Blood pressure systolic and diastolic"
  },
  "subject" : {
    "reference" : "Patient/bh-patient-example",
    "display" : "James Wolff"
  },
  "effectivePeriod" : {
    "start" : "2024-02-01T01:06:52.48Z",
    "end" : "2024-02-01T13:07:01.166Z"
  },
  "performer" : [{
    "reference" : "Practitioner/pcp-provider-example-1",
    "display" : "Dr. Doc Family"
  }],
  "component" : [{
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "96608-5",
        "display" : "Systolic blood pressure mean"
      }],
      "text" : "Average systolic blood pressure"
    },
    "valueQuantity" : {
      "value" : 157,
      "unit" : "mm[Hg]",
      "system" : "http://unitsofmeasure.org",
      "code" : "mm[Hg]"
    }
  },
  {
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "96609-3",
        "display" : "Diastolic blood pressure mean"
      }],
      "text" : "Average diastolic blood pressure"
    },
    "valueQuantity" : {
      "value" : 92,
      "unit" : "mm[Hg]",
      "system" : "http://unitsofmeasure.org",
      "code" : "mm[Hg]"
    }
  }]
}

```
